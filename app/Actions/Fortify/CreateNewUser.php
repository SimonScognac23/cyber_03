<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Support\Str;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    // VEDI APPUNTI PUNTO 13 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {

        $salt = Str::random(32); // VEDI APPUNTI PUNTO 17  Generiamo il sale
        $pepper = config('app.pepper'); // VEDI APPUNTI PUNTO 17 


        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],

            // VEDI APPUNTI PUNTO 17 Aggiungiamo il salt e pepper alla password
            'password' => Hash::make($input['password'].$salt.$pepper), // L' hash della password viene calcolato perchè sta scritto qui,io se tolgo l'hash 
            // e lascio solo input password nel database andrò a vedere la password in chiaro
            // oVVIAMENTE FARà L'HASH DI QUESTA CONFIGUrazione di psw

            'salt' => $salt, // VEDI APPUNTI PUNTO 17 ora ci dobbiamo assicurare che in app.php (CONFIG) dobbiamo creare il pepper VEDI APPUNTI PUNTO 18
        ]);
    }
}


// Ora creiamo  php artisan make:migration add_salt_column_to_users
// E andiamo in 2025_12_20_165101_add_salt_column_to_users VEDI APPUNTI PUNTO 14


// FINE APPUNTI PUNTO 13 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////777