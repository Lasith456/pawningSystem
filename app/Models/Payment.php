<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'pawn_ticket_id',
        'amount_paid',
        'interest_paid',
        'principal_paid',
        'remaining_interest',
        'remaining_loan',
    ];

    public function ticket()
    {
        return $this->belongsTo(PawnTicket::class, 'pawn_ticket_id');
    }
}
