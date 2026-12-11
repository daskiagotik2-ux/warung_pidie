<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();
        unset($data['profile_photo']);

        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo_path;
            $uploadDisk = config('filesystems.upload_disk', 'public');
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos', $uploadDisk);
            $user->update($data);
            if ($oldPhoto) {
                Storage::disk($uploadDisk)->delete($oldPhoto);
            }
        } else {
            $user->update($data);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $data = $request->validated();

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}
