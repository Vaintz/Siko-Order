<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return ['queue_date' => today(), 'queue_number' => 'MS-'.fake()->unique()->numerify('###'), 'order_token' => (string) Str::uuid(),
            'user_id' => User::factory(), 'order_source' => Order::SOURCE_WEB, 'customer_name' => fake()->name(),
            'customer_wa' => fake()->numerify('08##########'), 'customer_email' => fake()->safeEmail(),
            'payment_method' => Order::PAYMENT_QRIS_APP, 'payment_status' => Order::PAYMENT_UNPAID,
            'order_status' => Order::STATUS_PENDING, 'total_amount' => fake()->numberBetween(15000, 100000)];
    }
}
