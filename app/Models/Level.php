<?php

namespace App\Models;

use Database\Factories\LevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    /** @use HasFactory<LevelFactory> */
    use HasFactory;

    protected $fillable = ['name', 'extra_price', 'is_available'];

    protected function casts(): array
    {
        return ['extra_price' => 'integer', 'is_available' => 'boolean'];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
