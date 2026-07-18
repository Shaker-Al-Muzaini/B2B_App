<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->account_type === 'buyer') {
            return redirect()->intended('/buyer/dashboard');
        }

        if ($user->account_type === 'supplier') {
            return redirect()->intended('/supplier/dashboard');
        }

        return redirect()->intended('/dashboard');
    }
}
