<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        $google = Socialite::driver('google')->user();

        $usuario = User::firstOrCreate(
            ['email' => $google->getEmail()],
            [
                'name' => $google->getName(),
                'password' => Str::random(32),
                'rol' => 'comprador',
            ]
        );
        $usuario->update(['google_id' => $google->getId()]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended(route('carrito.index'));
    }
}