<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProviderController extends Controller
{
    // 1. Redirigir a Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Volver de Google
    public function callback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            // Buscar si el usuario ya existe por email
            $user = User::where('email', $socialUser->getEmail())->first();

            // Si no existe, lo creamos
            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'password' => bcrypt('123456dummy'), // Contraseña relleno
                    // 'google_id' => $socialUser->getId(),
                ]);
            }

            // Iniciar sesión
            Auth::login($user);
            return redirect('/dashboard');
            
        } catch (\Exception $e) {
            return redirect('/login');
        }
    }
}