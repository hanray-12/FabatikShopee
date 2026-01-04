<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total_price',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper label (buat badge UI)
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'paid' => 'Paid',
            'shipped' => 'Shipped',
            default => ucfirst((string)$this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-500',
            'paid' => 'bg-blue-600',
            'shipped' => 'bg-green-600',
            default => 'bg-gray-500',
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isShipped(): bool
    {
        return $this->status === 'shipped';
    }
}
