<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:pemilik,penjaga,penghuni,calon_penghuni',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('user.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        return redirect()->route('user.index');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        
        if (
    $user->id === auth()->id() &&
    $request->role !== $user->role
) {
    return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
}

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:pemilik,penjaga,penghuni,calon_penghuni',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8',
            ]);

            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('user.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
{
    // Mencegah pengguna menghapus akunnya sendiri
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
    }

    // Mencegah penghapusan akun pemilik terakhir
    if ($user->role === 'pemilik') {
        $jumlahPemilik = User::where('role', 'pemilik')->count();

        if ($jumlahPemilik <= 1) {
            return back()->with('error', 'Akun pemilik terakhir tidak dapat dihapus.');
        }
    }

    $user->delete();

    return redirect()->route('user.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}
}
