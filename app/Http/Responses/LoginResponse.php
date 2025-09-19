<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->hasRole('pacar')) {
            return redirect('/pacar/dashboard');
        } elseif ($user->hasRole('customer')) {
            return redirect('/dashboard/pacars');
        }

        return redirect('/dashboard');
    }
}
