<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user()->load('profile');

        $profile = $user->profile;

        // Cek jika profile tidak ada atau belum lengkap
        if (
            !$profile ||
            empty($profile->gender_id) ||
            empty($profile->location_id) ||
            empty($profile->birth_date) ||
            empty($profile->phone) ||
            empty($profile->bio)
        ) {
            return redirect()->route('profile.complete');
        }

        return redirect('/dashboard');
    }
}
