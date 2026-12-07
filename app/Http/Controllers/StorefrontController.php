<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Topping;
use App\Models\Variant;
use Illuminate\Contracts\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        return view('storefront.index', [
            'variants' => Variant::query()->where('is_available', true)->orderBy('name')->get(),
            'levels' => Level::query()->where('is_available', true)->orderBy('extra_price')->get(),
            'toppings' => Topping::query()->where('is_available', true)->orderBy('name')->get(),
        ]);
    }
}
