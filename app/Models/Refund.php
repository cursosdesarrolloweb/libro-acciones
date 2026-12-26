<?php

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = ['amount', 'status', 'gateway_id'];

    protected function casts(): array
    {
        return ['status' => RefundStatus::class];
    }
}
