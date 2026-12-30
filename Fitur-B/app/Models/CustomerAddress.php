<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $fillable = ['user_id', 'recipient_name', 'phone_number', 'full_address'];

    // 1 alamat dimiliki oleh 1 pelanggan
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}