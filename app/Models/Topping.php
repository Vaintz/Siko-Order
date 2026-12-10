<?php

namespace App\Models;

use Database\Factories\ToppingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    /** @use HasFactory<ToppingFactory> */
    use HasFactory;

    protected $fillable = ['name', 'extra_price', 'is_available'];

    protected function casts(): array
    {
        return ['extra_price' => 'integer', 'is_available' => 'boolean'];
    }
}
