<?php

namespace App\Http\Controllers;

use App\Models\PawnTicket;
use App\Models\Customer;
use App\Models\Package;
use App\Models\GoldItem;
use App\Models\GoldKarat;
use App\Models\ServiceCharge;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
// use PDF;
use Milon\Barcode\DNS1D;
use Barryvdh\DomPDF\Facade\Pdf;

class PawnTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ticket-list|ticket-create|ticket-edit|ticket-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:ticket-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ticket-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ticket-delete', ['only' => ['destroy']]);
    }

public function index(Request $request)
{
    $query = PawnTicket::with('customer');

    if ($request->search) {
        $search = $request->search;

        $query->where('ticket_no', 'LIKE', "%$search%")
            ->orWhereHas('customer', function ($q) use ($search) {
                $q->where('nic', 'LIKE', "%$search%")
                  ->orWhere('name', 'LIKE', "%$search%");
            });
    }

    $tickets = $query->latest()->paginate(10);

    return view('pawn_tickets.index', compact('tickets'));
}


    public function create(): View
    {
        return view('pawn_tickets.create', [
            'karats' => GoldKarat::where('active', 1)->get(),
            'packages' => Package::where('status', 1)->get(),
            'serviceCharges' => ServiceCharge::where('active', 1)->get(),
            'customers' => Customer::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'gold_karat_id' => 'required|exists:gold_karats,id',
            'weight_grams' => 'required|numeric|min:0.01',
            'damage_amount' => 'nullable|numeric|min:0',
            'loan_amount' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    // Calculate net value
                    $karat = \App\Models\GoldKarat::find($request->gold_karat_id);
                    if ($karat) {
                        $market = $request->weight_grams * $karat->price_per_gram;
                        $net = $market - ($request->damage_amount ?? 0);

                        if ($value > $net) {
                            $fail("The loan amount cannot be greater than the net value (Rs. " . number_format($net, 2) . ").");
                        }
                    }
                }
            ],
            'start_date' => 'required|date',
            'due_date' => 'required|date',
        ]);


        $karat = GoldKarat::findOrFail($request->gold_karat_id);
        $package = Package::findOrFail($request->package_id);
        $serviceCharge = $request->service_charge_id ? ServiceCharge::findOrFail($request->service_charge_id) : null;

        // Gold market calculation
        $marketValue = $request->weight_grams * $karat->price_per_gram;
        $damage = $request->damage_amount ?? 0;
        $netValue = max(0, $marketValue - $damage);

        // Create gold item
        $goldItem = GoldItem::create([
            'name' => $request->gold_name,
            'gold_karat_id' => $karat->id,
            'weight_grams' => $request->weight_grams,
            'market_value' => $marketValue,
            'damage_amount' => $damage,
            'net_value' => $netValue,
        ]);

        // Service charge
        $serviceChargeAmount = $serviceCharge ? 
            round(($request->loan_amount * $serviceCharge->percentage) / 100, 2) : 0;

        // Ticket dates
        $start = Carbon::parse($request->start_date);
        $due = (clone $start)->addMonths($package->months);

        // Generate ticket number
        $nextId = (PawnTicket::max('id') ?? 0) + 1;
        $ticketNo = 'PT-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        // Create ticket
        $ticket = PawnTicket::create([
            'ticket_no' => $ticketNo,
            'customer_id' => $request->customer_id,
            'package_id' => $package->id,
            'gold_item_id' => $goldItem->id,
            'service_charge_id' => $serviceCharge?->id,
            'loan_amount' => $request->loan_amount,
            'service_charge_amount' => $serviceChargeAmount,
            'start_date' => $start->toDateString(),
            'due_date' => $due->toDateString(),
            'interest_rate' => $package->percentage,
            'interest_amount' => 0,
        ]);

        // Update calculated interest
        $ticket->update([
            'interest_amount' => $ticket->calculateInterest(),
        ]);

return redirect()->route('pawn_tickets.pdf', $ticket->id);

    }

    public function show(PawnTicket $pawnTicket): View
    {
        return view('pawn_tickets.show', [
            'ticket' => $pawnTicket,
            'currentInterest' => $pawnTicket->calculateInterest(),
        ]);
    }
    public function printA5(PawnTicket $ticket)
{
    $ticket->load(['customer', 'package', 'goldItem']);

    return view('pawn_tickets.print_a5', [
        'ticket' => $ticket,
    ]);
}


public function pdf(PawnTicket $ticket)
{
    $ticket->load(['customer', 'package', 'goldItem', 'serviceCharge']);

    $barcode = (new DNS1D)->getBarcodeSVG(
        $ticket->ticket_no,
        'C128',
        2,      // width scale
        50,     // height
        'black',
        true
    );

    $currentInterest = $ticket->calculateInterest();

    $pdf = Pdf::loadView('pawn_tickets.pdf', [
        'ticket'          => $ticket,
        'barcode'         => $barcode,
        'currentInterest' => $currentInterest,
    ])->setPaper('a5', 'portrait');   // or 'landscape' if you prefer

    return $pdf->download("PawnTicket-{$ticket->ticket_no}.pdf");
}

public function calculateInterest(): float
{
    $start = Carbon::parse($this->start_date);
    $today = Carbon::today();

    // Days passed
    $diffDays = $start->diffInDays($today);

    // grace days from service charge
    $graceDays = $this->serviceCharge?->grace_days ?? 0;

    // effective payable days
    $effectiveDays = max(0, $diffDays - $graceDays);

    // monthly interest amount
    $monthlyInterest = ($this->loan_amount * $this->interest_rate) / 100;

    // daily interest based on 30-day cycle
    $dailyInterest = $monthlyInterest / 30;

    // total interest
    return round($dailyInterest * $effectiveDays, 2);
}
public function createPayment(PawnTicket $ticket)
{
    $ticket->load(['goldItem', 'package']);

    $currentInterest = $ticket->calculateInterest();

    return view('pawn_tickets.payments.create', [
        'ticket' => $ticket,
        'currentInterest' => $currentInterest,
    ]);
}
public function storePayment(Request $request, PawnTicket $ticket)
{
    $currentInterest = $ticket->calculateInterest();

    $request->validate([
        'amount' => "required|numeric|min:$currentInterest",
    ]);

    $amount = $request->amount;

    // Step 1: Pay interest first
    $interestPaid = min($amount, $currentInterest);

    // Step 2: Remaining goes to principal
    $principalPaid = max(0, $amount - $currentInterest);

    // Step 3: Update loan
    $newLoanAmount = max(0, $ticket->loan_amount - $principalPaid);

    // Save payment record
    $ticket->payments()->create([
        'amount_paid' => $amount,
        'interest_paid' => $interestPaid,
        'principal_paid' => $principalPaid,
        'remaining_interest' => 0,
        'remaining_loan' => $newLoanAmount,
    ]);

    // Update ticket loan amount
    $ticket->loan_amount = $newLoanAmount;
    $ticket->interest_amount = 0; // reset interest after payment
    $ticket->save();

    return redirect()
        ->route('pawn_tickets.show', $ticket->id)
        ->with('success', 'Payment recorded successfully.');
}

}
