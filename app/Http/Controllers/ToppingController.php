<?php

namespace App\Http\Controllers;

use App\Models\Topping;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ToppingController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index(): RedirectResponse
    {
        $this->authorizeAdmin();

        return redirect()->to(route('menu.index').'#toppings');
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'toppings', 'title' => 'Tambah Topping', 'item' => new Topping]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        Topping::create($this->validated($request));

        return redirect()->route('menu.index')->with('success', 'Topping berhasil ditambahkan.');
    }

    public function edit(Topping $topping): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'toppings', 'title' => 'Edit Topping', 'item' => $topping]);
    }

    public function update(Request $request, Topping $topping): RedirectResponse
    {
        $this->authorizeAdmin();
        $topping->update($this->validated($request, $topping));

        return redirect()->route('menu.index')->with('success', 'Topping berhasil diperbarui.');
    }

    public function destroy(Topping $topping): RedirectResponse
    {
        $this->authorizeAdmin();
        $topping->delete();

        return redirect()->route('menu.index')->with('success', 'Topping berhasil dihapus.');
    }

    private function validated(Request $request, ?Topping $topping = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('toppings', 'name')->ignore($topping?->id)],
            'extra_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'is_available' => ['required', 'boolean'],
        ]);
    }
}
