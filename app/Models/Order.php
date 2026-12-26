<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Base\Order
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            OrderStatus::Pending,
            OrderStatus::Paid,
        ], true);
    }

    public function canBeShipped(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    public function canBeRefunded(): bool
    {
        return in_array($this->status, [
            OrderStatus::Paid,
            OrderStatus::Shipped,
        ], true);
    }

    public function changeStatus(OrderStatus $status): void
    {
        $this->status = $status;

        if ($this->isDirty('status')) {
            $this->status_changed_at = now();
        }

        $this->save();
    }
}
