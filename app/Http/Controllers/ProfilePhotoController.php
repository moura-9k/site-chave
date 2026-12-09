<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilePhotoController extends Controller
{
    public function edit(): View
    {
        return view('profile.photo');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Escolha uma imagem para enviar.',
            'photo.image' => 'O arquivo precisa ser uma imagem válida.',
            'photo.mimes' => 'Use uma imagem JPG, PNG ou WEBP.',
            'photo.max' => 'A imagem deve ter no máximo 2 MB.',
        ]);

        $user = $request->user();
        $oldPhoto = $user->profile_photo_path;
        $user->profile_photo_path = $request->file('photo')->store('profile-photos', 'public');
        $user->save();

        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return back()->with('sucesso', 'Foto de perfil atualizada com sucesso.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $photo = $user->profile_photo_path;
        $user->profile_photo_path = null;
        $user->save();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return back()->with('sucesso', 'Foto de perfil removida.');
    }
}
