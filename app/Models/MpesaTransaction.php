<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpesaTransaction extends Model
{
        protected $fillable = [
        'checkout_request_id',
        'phone',
        'amount',
        'status',
        'receipt',
    ];
}
