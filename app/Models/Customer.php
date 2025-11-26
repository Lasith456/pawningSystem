<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'nic',
        'mobile',
        'email',
        'address',
        'birthday',
        'age',
        'gender',
        'occupation',
        'photo',
    ];
}
