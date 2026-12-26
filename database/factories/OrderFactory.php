<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => OrderStatus::Paid,
            'total' => 4999,
            'shipping_address' => [
                'street' => 'Calle Mayor, 4',
                'city' => 'Sevilla',
                'zip' => '41001',
            ],
        ];
    }
}
