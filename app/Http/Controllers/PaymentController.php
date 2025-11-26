<?php

namespace App\Http\Controllers;

use App\Models\PawnTicket;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(
            'permission:payment-create',
            ['only' => ['create', 'store']]
        );

        $this->middleware(
            'permission:payment-view',
            ['only' => ['history']]
        );
    }

    /**
     * Show payment form
     */
    public function create(PawnTicket $ticket)
    {
        $ticket->load('customer', 'payments');

        return view('payments.create', [
            'ticket' => $ticket,
            'currentInterest' => $ticket->calculateInterest(),
            'remainingLoan' => $ticket->loan_amount,
        ]);
    }

    /**
     * Store a payment
     */
    public function store(Request $request, PawnTicket $ticket)
    {
        $currentInterest = $ticket->calculateInterest();

        // VALIDATION
        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:' . max(1, $currentInterest),   // cannot pay less than interest
            ],
        ]);

        $amount = $request->amount;

        // 1️⃣ PAY INTEREST FIRST
        $interestPaid = min($amount, $currentInterest);

        // 2️⃣ THEN PRINCIPAL (LOAN)
        $principalPaid = max(0, $amount - $currentInterest);

        // 3️⃣ UPDATED LOAN BALANCE
        $newLoan = max(0, $ticket->loan_amount - $principalPaid);

        // 4️⃣ SAVE PAYMENT RECORD
        $payment = Payment::create([
            'pawn_ticket_id' => $ticket->id,
            'amount_paid'    => $amount,
            'interest_paid'  => $interestPaid,
            'principal_paid' => $principalPaid,
            'remaining_interest' => 0,  // interest cleared after payment
            'remaining_loan' => $newLoan,
        ]);

        // 5️⃣ UPDATE TICKET
        $ticket->loan_amount = $newLoan;
        $ticket->interest_amount = 0; // reset accumulated interest
        $ticket->save();

        return redirect()
            ->route('pawn_tickets.show', $ticket->id)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Show full payment history
     */
public function history(PawnTicket $ticket)
{
    $payments = $ticket->payments()->orderBy('created_at', 'desc')->get();

    return view('payments.history', compact('ticket', 'payments'));
}

}

