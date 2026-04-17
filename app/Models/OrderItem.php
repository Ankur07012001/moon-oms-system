<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_name', 'amount', 'quantity', 'total'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
