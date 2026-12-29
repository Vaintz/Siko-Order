<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const SOURCE_WEB = 'web';

    public const SOURCE_KASIR = 'kasir';

    public const PAYMENT_QRIS_APP = 'qris_app';

    public const PAYMENT_QRIS_KASIR = 'qris_kasir';

    public const PAYMENT_CASH_KASIR = 'cash_kasir';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_WAITING_VERIFICATION = 'waiting_verification';

    public const PAYMENT_PAID = 'paid';

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_COOKING = 'cooking';

    public const STATUS_READY = 'ready';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = ['queue_date', 'queue_number', 'order_token', 'user_id', 'order_source',
        'customer_name', 'customer_wa', 'customer_email', 'payment_method', 'payment_status',
        'payment_proof', 'order_status', 'total_amount', 'receipt_sent_at', 'midtrans_order_id', 'midtrans_transaction_id', 'midtrans_qr_string', 'midtrans_qr_url', 'midtrans_expires_at'];

    protected function casts(): array
    {
        return ['queue_date' => 'date', 'total_amount' => 'integer', 'receipt_sent_at' => 'datetime', 'midtrans_expires_at' => 'datetime'];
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
