<?php

namespace App\Http\Controllers;

use App\Http\Requests\KasirRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class KasirController extends Controller
{
    /**
     * Daftar semua akun kasir.
     */
    public function index(): View
    {
        $kasir = User::where('role', 'kasir')->latest()->get();

        return view('kasir.index', compact('kasir'));
    }

    /**
     * Form tambah kasir baru.
     */
    public function create(): View
    {
        return view('kasir.create');
    }

    /**
     * Simpan kasir baru.
     */
    public function store(KasirRequest $request): RedirectResponse
    {
        User::create([
            'name'     => $request->input('name'),
            'username' => $request->input('username'),
            'password' => Hash::make($request->input('password')),
            'role'     => 'kasir',
        ]);

        return redirect()
            ->route('kasir.index')
            ->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    /**
     * Form edit akun kasir.
     */
    public function edit(User $kasir): View
    {
        abort_if($kasir->isAdmin(), 403, 'Tidak bisa mengedit akun Admin.');

        return view('kasir.edit', compact('kasir'));
    }

    /**
     * Update akun kasir.
     */
    public function update(KasirRequest $request, User $kasir): RedirectResponse
    {
        abort_if($kasir->isAdmin(), 403);

        $data = [
            'name'     => $request->input('name'),
            'username' => $request->input('username'),
        ];

        // Password hanya diganti kalau diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $kasir->update($data);

        return redirect()
            ->route('kasir.index')
            ->with('success', 'Akun kasir berhasil diperbarui.');
    }

    /**
     * Hapus akun kasir.
     */
    public function destroy(User $kasir): RedirectResponse
    {
        abort_if($kasir->isAdmin(), 403, 'Tidak bisa menghapus akun Admin.');
        abort_if($kasir->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');

        $kasir->delete();

        return redirect()
            ->route('kasir.index')
            ->with('success', 'Akun kasir berhasil dihapus.');
    }
}
