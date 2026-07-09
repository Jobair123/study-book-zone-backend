<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'order_no', 'ebook_id', 'customer_name', 'customer_email',
        'customer_phone', 'amount', 'status', 'payment_method', 'transaction_id',
    ];

    public function ebook() { return $this->belongsTo(Ebook::class); }
}
