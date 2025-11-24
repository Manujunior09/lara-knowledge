<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // dd($request->all());
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        // Traitement de l'image de l'avatat
        if ($request->hasFile('avatar')) {
            // dd($request->file('avatar'));
            // dd('une image a été téléchargée');
            // 1. Supprimer l'ancienne image si elle existe
            // Supprimer l'ancienne image si elle existe (protéger contre null)
            $oldAvatar = $request->user()->getOriginal('avatar');
            if (!empty($oldAvatar) && is_string($oldAvatar) && Storage::disk('public')->exists($oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }

            // 2. Stocker la nouvelle image
            $path = $request->file('avatar')->store('avatars', 'public');
            // dd($path);
            // 3. Sauvegarder le chemin de l'image dans la base de données
            $request->user()->avatar = $path;
            $request->user()->save();

        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
