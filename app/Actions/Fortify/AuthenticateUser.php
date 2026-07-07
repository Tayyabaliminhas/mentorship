<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;

class AuthenticateUser
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function __invoke(Request $request)
    {
        $user = User::where(Fortify::username(), $request->{Fortify::username()})->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                Fortify::username() => [__('The provided credentials are incorrect.')],
            ]);
        }

        // Check if user is blocked
        if ($user->isBlocked()) {
            throw ValidationException::withMessages([
                Fortify::username() => [$user->getBlockMessage()],
            ]);
        }

        // Check if user status is not active
        if ($user->status !== 'active') {
            throw ValidationException::withMessages([
                Fortify::username() => ['Your account is not active. Please contact the administrator.'],
            ]);
        }

        return $user;
    }
}

