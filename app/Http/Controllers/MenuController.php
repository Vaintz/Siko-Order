<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Topping;
use App\Models\Variant;
use Illuminate\Contracts\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('menu.index', [
            'variants' => Variant::query()->orderBy('name')->get(),
            'levels' => Level::query()->orderBy('extra_price')->get(),
            'toppings' => Topping::query()->orderBy('name')->get(),
            'canManage' => auth()->user()->isAdmin(),
        ]);
    }
}
