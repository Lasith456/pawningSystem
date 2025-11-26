<?php

namespace App\Http\Controllers;

use App\Models\PawnTicket;
use App\Models\Customer;
use App\Models\Package;
use App\Models\ServiceCharge;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use Milon\Barcode\DNS1D;
use Barryvdh\DomPDF\Facade\Pdf;

class VehiclePawnTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ticket-list|ticket-create|ticket-edit|ticket-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:ticket-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ticket-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ticket-delete', ['only' => ['destroy']]);
    }

    /* ===============================
     * LIST VEHICLE TICKETS
     * =============================== */
    public function index(): View
    {
        $tickets = PawnTicket::whereNotNull('vehicle_id')
            ->with(['customer', 'vehicle'])
            ->latest()
            ->paginate(10);

        return view('pawn_tickets.vehicle.index', compact('tickets'));
    }

    /* ===============================
     * CREATE
     * =============================== */
    public function create(): View
    {
        return view('pawn_tickets.vehicle.create', [
            'customers' => Customer::all(),
            'vehicles' => Vehicle::all(),
            'packages' => Package::where('status', 1)->get(),
            'serviceCharges' => ServiceCharge::where('active', 1)->get(),
        ]);
    }

    /* ===============================
     * STORE
     * =============================== */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'package_id' => 'required|exists:packages,id',
            'loan_amount' => 'required|numeric|min:1000',
            'start_date' => 'required|date',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $package = Package::findOrFail($request->package_id);

        if ($request->loan_amount > $vehicle->net_value) {
            return back()->withErrors(['loan_amount' =>
                "Loan cannot exceed vehicle net value (Rs. ".number_format($vehicle->net_value,2).")"
            ]);
        }

        $serviceCharge = $request->service_charge_id
            ? ServiceCharge::findOrFail($request->service_charge_id)
            : null;

        $serviceChargeAmount = $serviceCharge
            ? round(($request->loan_amount * $serviceCharge->percentage) / 100, 2)
            : 0;

        $start = Carbon::parse($request->start_date);
        $due = (clone $start)->addMonths($package->months);

        $nextId = (PawnTicket::max('id') ?? 0) + 1;
        $ticketNo = 'VT-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $ticket = PawnTicket::create([
            'ticket_no' => $ticketNo,
            'customer_id' => $request->customer_id,
            'package_id' => $package->id,
            'vehicle_id' => $vehicle->id,
            'service_charge_id' => $serviceCharge?->id,
            'loan_amount' => $request->loan_amount,
            'service_charge_amount' => $serviceChargeAmount,
            'start_date' => $start->toDateString(),
            'due_date' => $due->toDateString(),
            'interest_rate' => $package->percentage,
            'interest_amount' => 0,
            'status' => 'active',
        ]);

        $ticket->update([
            'interest_amount' => $ticket->calculateInterest(),
        ]);

        return redirect()->route('pawn_tickets.vehicle.show', $ticket->id)
                         ->with('success', 'Vehicle pawn ticket created successfully.');
    }

    /* ===============================
     * SHOW
     * =============================== */
    public function show(PawnTicket $ticket): View
    {
        return view('pawn_tickets.vehicle.show', [
            'ticket' => $ticket->load(['customer', 'vehicle', 'package']),
            'currentInterest' => $ticket->calculateInterest(),
        ]);
    }

    /* ===============================
     * PRINT A5
     * =============================== */
    public function printA5(PawnTicket $ticket)
    {
        return view('pawn_tickets.vehicle.print_a5', [
            'ticket' => $ticket->load(['customer', 'vehicle', 'package'])
        ]);
    }

    /* ===============================
     * PDF DOWNLOAD
     * =============================== */
    public function pdf(PawnTicket $ticket)
    {
        $barcode = (new DNS1D)->getBarcodeSVG($ticket->ticket_no, 'C128', 2, 50, 'black', true);

        $pdf = Pdf::loadView('pawn_tickets.vehicle.pdf', [
            'ticket' => $ticket->load(['customer', 'vehicle', 'package']),
            'barcode' => $barcode,
            'currentInterest' => $ticket->calculateInterest(),
        ]);

        return $pdf->download("VehicleTicket-{$ticket->ticket_no}.pdf");
    }

    /* ===============================
     * DELETE
     * =============================== */
    public function destroy(PawnTicket $ticket)
    {
        $ticket->delete();
        return back()->with('success', 'Vehicle pawn ticket deleted.');
    }
}
