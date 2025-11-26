<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldKarat extends Model
{
    protected $fillable = [
        'name',
        'purity',
        'price_per_gram',
        'active',
    ];
}
