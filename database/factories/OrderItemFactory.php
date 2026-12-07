<?php

namespace Database\Factories;

use App\Models\Level;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderItem> */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $unitPrice = fake()->numberBetween(15000, 40000);
        $quantity = fake()->numberBetween(1, 3);

        return ['order_id' => Order::factory(), 'variant_id' => Variant::factory(), 'level_id' => Level::factory(),
            'toppings_json' => [], 'qty' => $quantity, 'unit_price' => $unitPrice, 'subtotal' => $unitPrice * $quantity];
    }
}
