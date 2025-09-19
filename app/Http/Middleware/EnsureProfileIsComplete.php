<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // Jangan blokir halaman pengisian profil
    if (Route::currentRouteName() === 'profile.complete') {
        return $next($request);
    }

    $user = $request->user()->load('profile');

    $profile = $user->profile;

    // Cek jika belum ada profile ATAU isinya belum lengkap
    if (
        !$profile ||
        empty($profile->gender_id) ||
        empty($profile->location_id) ||
        empty($profile->birth_date) ||
        empty($profile->phone) ||
        empty($profile->bio) ||
        $profile->phone === '-' ||
        $profile->bio === '-'
    ) {
        return redirect()->route('profile.complete');
    }

    return $next($request);
}

}
