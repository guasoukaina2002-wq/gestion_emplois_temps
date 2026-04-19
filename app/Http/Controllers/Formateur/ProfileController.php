<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Show the formateur's profile.
     */
    public function show()
    {
        $formateur = auth()->user()->formateur;

        if (! $formateur) {
            abort(403, 'Aucun profil formateur associé à votre compte.');
        }

        return view('formateur.profile', compact('formateur'));
    }

    /**
     * Update the formateur's profile.
     */
    public function update(Request $request)
    {
        $formateur = auth()->user()->formateur;

        if (! $formateur) {
            abort(403, 'Aucun profil formateur associé à votre compte.');
        }

        $rules = [
            'name'       => ['required', 'string', 'max:255'],
            'telephone'  => ['nullable', 'string', 'max:20'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['string', 'min:8', 'confirmed'];
        }

        $validated = $request->validate($rules);

        $formateur->update([
            'telephone'  => $validated['telephone'] ?? null,
            'specialite' => $validated['specialite'] ?? null,
        ]);

        $userUpdate = ['name' => $validated['name']];
        if ($request->filled('password')) {
            $userUpdate['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }
        auth()->user()->update($userUpdate);

        return redirect()->route('formateur.profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}
