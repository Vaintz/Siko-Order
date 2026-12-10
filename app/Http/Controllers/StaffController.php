<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index(): View
    {
        $this->authorizeAdmin();

        return view('staff.index', [
            'staff' => User::query()->where('role', User::ROLE_KASIR)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_KASIR,
            'is_active' => true,
        ]);

        return redirect()->route('staff.index')->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function update(Request $request, int $user): RedirectResponse
    {
        $this->authorizeAdmin();
        $cashier = User::query()->where('role', User::ROLE_KASIR)->findOrFail($user);
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $cashier->update(['is_active' => $data['is_active']]);

        return redirect()->route('staff.index')->with('success', 'Status akun kasir berhasil diperbarui.');
    }

    public function resetPassword(int $user): RedirectResponse
    {
        $this->authorizeAdmin();
        $cashier = User::query()->where('role', User::ROLE_KASIR)->findOrFail($user);
        $temporaryPassword = Str::password(12);
        $cashier->forceFill(['password' => Hash::make($temporaryPassword)])->save();

        return redirect()->route('staff.index')->with('temporary_password', [
            'name' => $cashier->name,
            'password' => $temporaryPassword,
        ]);
    }
}
