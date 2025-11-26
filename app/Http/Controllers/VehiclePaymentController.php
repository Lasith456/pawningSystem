<?php

namespace App\Http\Controllers;

use App\Models\PawnTicket;
use Illuminate\Http\Request;

class VehiclePaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:payment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:payment-view', ['only' => ['history']]);
    }
public function index()
{
    dd('sadc');
    $payments = VehiclePayment::with(['ticket', 'ticket.customer', 'ticket.vehicle'])
        ->latest()
        ->paginate(20);

    return view('payments.vehicle.index', compact('payments'));
}

    /* CREATE PAYMENT */
    public function create(PawnTicket $ticket)
    {
        return view('payments.vehicle.create', [
            'ticket' => $ticket,
            'interestDue' => $ticket->remainingInterest(),
            'loanDue' => $ticket->remainingLoan(),
        ]);
    }

    /* STORE PAYMENT */
    public function store(Request $request, PawnTicket $ticket)
    {
        $interestDue = $ticket->remainingInterest();
        $loanDue = $ticket->remainingLoan();

        $request->validate([
            'amount' => "required|numeric|min:$interestDue",
        ]);

        $amount = $request->amount;

        $interestPaid = min($amount, $interestDue);
        $principalPaid = max(0, $amount - $interestDue);

        $remainingLoan = max(0, $loanDue - $principalPaid);

        $ticket->payments()->create([
            'amount_paid' => $amount,
            'interest_paid' => $interestPaid,
            'principal_paid' => $principalPaid,
            'remaining_interest' => 0,
            'remaining_loan' => $remainingLoan,
        ]);

        $ticket->update([
            'loan_amount' => $remainingLoan,
            'interest_amount' => 0,
        ]);

        return redirect()->route('payments.vehicle.show', $ticket->id)
                         ->with('success', 'Payment added successfully.');
    }

    /* HISTORY */
    public function history(PawnTicket $ticket)
    {
        return view('payments.vehicle.history', [
            'ticket' => $ticket,
            'payments' => $ticket->payments()->latest()->get(),
        ]);
    }
}
