<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'type',
        'make',
        'model',
        'year',
        'number_plate',
        'chassis_no',
        'engine_no',
        'fuel_type',
        'transmission',
        'mileage',
        'color',
        'market_value',
        'forced_sale_value',
        'net_value',
        'storage_location',
        'slot_no',
        'key_no',
    ];

    public function pawnTickets()
    {
        return $this->hasMany(PawnTicket::class);
    }

    public function documents()
    {
        return $this->hasMany(VehicleDocument::class);
    }

    public function photos()
    {
        return $this->hasMany(VehiclePhoto::class);
    }
}
