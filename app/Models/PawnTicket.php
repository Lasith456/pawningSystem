<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PawnTicket extends Model
{
    protected $fillable = [
        'ticket_no',
        'customer_id',
        'package_id',
        'gold_item_id',
        'vehicle_id',
        'service_charge_id',
        'loan_amount',
        'service_charge_amount',
        'start_date',
        'due_date',
        'interest_rate',
        'interest_amount',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date'   => 'date',
    ];

    /* ---------- RELATIONSHIPS ---------- */

    public function customer() { return $this->belongsTo(Customer::class); }
    public function package() { return $this->belongsTo(Package::class); }
    public function goldItem() { return $this->belongsTo(GoldItem::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function serviceCharge() { return $this->belongsTo(ServiceCharge::class); }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'pawn_ticket_id');
    }

    /* ---------- INTEREST CALCULATION ---------- */

    public function calculateInterest(): float
    {
        $start = Carbon::parse($this->start_date);
        $today = Carbon::today();

        $diffDays = $start->diffInDays($today);

        $graceDays = $this->serviceCharge?->grace_days ?? 0;

        $effectiveDays = max(0, $diffDays - $graceDays);

        $monthlyInterest = ($this->loan_amount * $this->interest_rate) / 100;

        $perDay = $monthlyInterest / 30;

        return round($effectiveDays * $perDay, 2);
    }

    /* ---------- PAYMENT HELPERS ---------- */

    public function totalInterestPaid(): float
    {
        return (float) $this->payments()->sum('interest_paid');
    }

    public function totalPrincipalPaid(): float
    {
        return (float) $this->payments()->sum('principal_paid');
    }

    public function remainingInterest(): float
    {
        return max(0, $this->calculateInterest() - $this->totalInterestPaid());
    }

    public function remainingLoan(): float
    {
        return max(0, $this->loan_amount - $this->totalPrincipalPaid());
    }

    public function totalPayableToday(): float
    {
        return round(
            $this->remainingInterest()
            + $this->remainingLoan()
            + $this->service_charge_amount,
            2
        );
    }
}
