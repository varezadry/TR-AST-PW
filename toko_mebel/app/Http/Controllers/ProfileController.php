<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\AvatarImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function update(UpdateProfileRequest $request, AvatarImageOptimizer $avatars): RedirectResponse
    {
        $user = $request->user();
        $user->name = $request->validated('name');

        if ($request->hasFile('avatar')) {
            $previous = $user->avatar;
            $user->avatar = $avatars->store($request->file('avatar'));
            $user->save();
            $avatars->delete($previous);
        } else {
            $user->save();
        }

        return redirect()->route('profile.show')->with('status', 'Profil diperbarui.');
    }

    public function destroyPhoto(AvatarImageOptimizer $avatars): RedirectResponse
    {
        $user = Auth::user();
        $avatars->delete($user->avatar);
        $user->update(['avatar' => null]);

        return redirect()->route('profile.show')->with('status', 'Foto profil dihapus. Avatar otomatis dipakai kembali.');
    }
}
