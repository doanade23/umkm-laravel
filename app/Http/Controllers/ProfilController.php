<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        return view('profil.edit', compact('user'));
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        $user = auth()->user();

        $data = [
            'name'     => $request->input('name'),
            'username' => $request->input('username'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $user->update($data);

        return redirect()
            ->route('profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
