<?php

namespace App\Models;

use App\Support\PaymentChannels;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_pembeli', 'alamat', 'total_harga', 'ongkir', 'status', 'payment_status', 'payment_method', 'payment_channel', 'payment_reference', 'payment_expires_at', 'paid_at', 'cancelled_at', 'user_id'])]
class Order extends Model
{
    /** Status pemenuhan yang boleh dipilih admin (setelah dibayar). */
    public const FULFILLMENT_STATUSES = ['pending', 'diproses', 'dikirim', 'selesai'];

    public const STATUS_CANCELLED = 'dibatalkan';

    public const PAYMENT_STATUSES = ['unpaid', 'pending', 'paid', 'failed', 'refunded', 'expired', 'cancelled'];

    private const STATUS_LABELS = [
        'pending' => 'Menunggu pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    private const PAYMENT_LABELS = [
        'unpaid' => 'Belum dibayar',
        'pending' => 'Menunggu pembayaran',
        'paid' => 'Lunas',
        'failed' => 'Gagal',
        'refunded' => 'Dikembalikan',
        'expired' => 'Kedaluwarsa',
        'cancelled' => 'Dibatalkan',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'paid_at' => 'datetime',
            'payment_expires_at' => 'datetime',
            'cancelled_at' => 'datetime',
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

    /** Pesanan yang masih bisa dibayar. */
    public function isAwaitingPayment(): bool
    {
        return $this->status === 'pending'
            && in_array($this->payment_status, ['unpaid', 'pending'], true);
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public function getPaymentChannelLabelAttribute(): string
    {
        return PaymentChannels::label($this->payment_channel);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return PaymentChannels::methodLabel($this->payment_method);
    }
}
