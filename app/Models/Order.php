<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total_price', 'status', 'payment_method', 'shipping_address', 'phone_number', 'stripe_session_id'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return __('order_status.'.$this->status);
    }

    public function cancel(): void
    {
        if ($this->status === 'annulée') {
            return;
        }

        $this->loadMissing('items.product');

        foreach ($this->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        $this->update(['status' => 'annulée']);
    }
}
