<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_pembeli', 'alamat', 'total_harga', 'ongkir', 'status', 'payment_status', 'midtrans_order_id', 'snap_token', 'paid_at', 'user_id'])]
class Order extends Model
{
    public const FULFILLMENT_STATUSES = ['pending', 'diproses', 'dikirim', 'selesai'];

    public const PAYMENT_STATUSES = ['unpaid', 'pending', 'paid', 'failed', 'refunded'];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
