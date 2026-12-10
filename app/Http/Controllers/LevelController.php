<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LevelController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index(): RedirectResponse
    {
        $this->authorizeAdmin();

        return redirect()->to(route('menu.index').'#levels');
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'levels', 'title' => 'Tambah Level Pedas', 'item' => new Level]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        Level::create($this->validated($request));

        return redirect()->route('menu.index')->with('success', 'Level pedas berhasil ditambahkan.');
    }

    public function edit(Level $level): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'levels', 'title' => 'Edit Level Pedas', 'item' => $level]);
    }

    public function update(Request $request, Level $level): RedirectResponse
    {
        $this->authorizeAdmin();
        $level->update($this->validated($request, $level));

        return redirect()->route('menu.index')->with('success', 'Level pedas berhasil diperbarui.');
    }

    public function destroy(Level $level): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_if($level->orderItems()->exists(), 422, 'Level sudah digunakan pada pesanan dan tidak dapat dihapus.');
        $level->delete();

        return redirect()->route('menu.index')->with('success', 'Level pedas berhasil dihapus.');
    }

    private function validated(Request $request, ?Level $level = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('levels', 'name')->ignore($level?->id)],
            'extra_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'is_available' => ['required', 'boolean'],
        ]);
    }
}
