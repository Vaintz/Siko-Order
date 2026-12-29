<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Services\CloudinaryImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VariantController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index(): RedirectResponse
    {
        $this->authorizeAdmin();

        return redirect()->to(route('menu.index').'#variants');
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'variants', 'title' => 'Tambah Varian Mie', 'item' => new Variant]);
    }

    public function store(Request $request, CloudinaryImageStorage $images): RedirectResponse
    {
        $this->authorizeAdmin();
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $images->upload($request->file('image'));
        }

        Variant::create($data);

        return redirect()->route('menu.index')->with('success', 'Varian mie berhasil ditambahkan.');
    }

    public function edit(Variant $variant): View
    {
        $this->authorizeAdmin();

        return view('menu.form', ['type' => 'variants', 'title' => 'Edit Varian Mie', 'item' => $variant]);
    }

    public function update(Request $request, Variant $variant, CloudinaryImageStorage $images): RedirectResponse
    {
        $this->authorizeAdmin();
        $data = $this->validated($request, $variant);

        if ($request->hasFile('image')) {
            $newImagePath = $images->upload($request->file('image'));
            $images->delete($variant->image_path);
            $data['image_path'] = $newImagePath;
        }

        $variant->update($data);

        return redirect()->route('menu.index')->with('success', 'Varian mie berhasil diperbarui.');
    }

    public function destroy(Variant $variant, CloudinaryImageStorage $images): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_if($variant->orderItems()->exists(), 422, 'Varian sudah digunakan pada pesanan dan tidak dapat dihapus.');

        $images->delete($variant->image_path);
        $variant->delete();

        return redirect()->route('menu.index')->with('success', 'Varian mie berhasil dihapus.');
    }

    private function validated(Request $request, ?Variant $variant = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('variants', 'name')->ignore($variant?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'base_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'is_available' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }
}
