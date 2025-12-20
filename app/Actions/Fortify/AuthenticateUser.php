<?php


// VEDI APPUNTI PUNTO 15 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

namespace App\Actions\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticateUser
{
    public function __invoke(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password'); //Recupera i dati di cui ha bisogno, solo email e password
        $user = \App\Models\User::where('email', $credentials['email'])->first(); // Fa una query su user dove cerca per email, facendo le query solo per email ci rende piu sicuri 
        if ($user) {  // Se trovo un utente con questa email andiamo nel controllo
            $pepper = config('app.pepper'); // pepper ha una variabile su .env 
            $passwordWithSaltPepper = $credentials['password'] . $user->salt . $pepper; // Qui ho l'utente che ha il "sale" associato piu la concatenazione del pepper
            if (Hash::check($passwordWithSaltPepper, $user->password)) { // Faccio una verifica degli hash, il primo con il secondo se sono uguali ci sarà l'azione di login vedi sotto 
                Auth::login($user); // Azione di login , altrimenti ritorniamo null
                return $user;
            }
        }
        return null;
    }
}

// Per far funzionare tutto cio devo aggiungere nel fortify service Provider (FortiyServiceProvider.php)
// VEDI APPUNTI PUNTO 16



// FINE APPUNTI PUNTO 15 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
