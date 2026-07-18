<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $home = $request->user()->account_type === 'buyer'
            ? '/buyer/dashboard'
            : '/supplier/dashboard';

        return redirect($home);
    }
}
