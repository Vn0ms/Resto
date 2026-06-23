<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'transfer_bank_name',
        'transfer_account_number',
        'transfer_account_name',
        'qris_image'
    ];
}
