<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldItem extends Model
{
    protected $fillable = [
        'name',
        'gold_karat_id',
        'weight_grams',
        'market_value',
        'damage_amount',
        'net_value',
    ];

    public function karat()
    {
        return $this->belongsTo(GoldKarat::class, 'gold_karat_id');
    }
}
