<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'store' => $user->store,
            'ordersCount' => method_exists($user, 'orders') ? $user->orders()->count() : 0,
            'favoritesCount' => method_exists($user, 'favorites') ? $user->favorites()->count() : 0,
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($request->has('phone')) {
            $request->validate(['phone' => ['nullable', 'string', 'max:20']]);
            $user->phone = $request->phone;
        }

        if ($request->boolean('remove_avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
        } elseif ($request->hasFile('avatar')) {
            $request->validate(['avatar' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->boolean('remove_cover')) {
            if ($user->cover) Storage::disk('public')->delete($user->cover);
            $user->cover = null;
        } elseif ($request->hasFile('cover')) {
            $request->validate(['cover' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072']]);
            if ($user->cover) Storage::disk('public')->delete($user->cover);
            $user->cover = $request->file('cover')->store('covers', 'public');
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function security(Request $request): View
    {
        return view('profile.security', ['user' => $request->user()]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password']]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}