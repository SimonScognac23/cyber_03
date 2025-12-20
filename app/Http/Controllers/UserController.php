<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image as Image;

class UserController extends Controller
{
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // APPUNTI PUNTO 2 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // UNSECURE Questa non va bene e la dismettiamo

    // public function show($id)
    // {
    //     $user = User::findOrFail($id);
    //
    //     return view('auth.profile', compact('user'));
    // }

    // SECURE
    // Questa fa si che prova a verificare se NON sei loggato, vai fuori, altrimenti ( se sei loggato ) quest user prende
    // il valore e lo restituisce, quindi qui sto restituendo l'USER LOGGATO, in modo che non posso piu prendere utenti random
    public function profile()
    {
        if (!$user = Auth::user()) {
            return response()->json(['message' => 'Forbidden Operation'], 403);
        }

        return view('auth.profile', compact('user'));
    }

    // Adesso per completare devo modificare nella navbar, VEDI APPUNTI PUNTO 3  _nav.blade.php

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // FINE APPUNTI PUNTO 2 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->update($request->all());

        return back()->with('message', 'User updated');
    }

    public function changeEmail(Request $request)
    {
        if (!$user = Auth::user()) {
            return response()->json(['message' => 'Forbidden Operation'], 403);
        }

        $user->email = $request->email;
        $user->save();

        return back()->with('message', 'Changed successfully');
    }

    public function changeName(Request $request)
    {
        if (!$user = Auth::user()) {
            return response()->json(['message' => 'Forbidden Operation'], 403);
        }

        $user->name = $request->name;
        $user->save();

        return back()->with('message', 'Changed successfully');
    }


    //APPUNTI PUNTO 12 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    public function changeImg(Request $request)
    {
        if (!$user = Auth::user()) {
            return back()->with('message', 'Please Log In');
        }

        if (!$request->hasFile('avatar')) {
            return back()->with('message', 'Forbidden Operation');
        }

        if (!file_exists(storage_path("app/public/images/users/" . $user->id))) {
            mkdir(storage_path("app/public/images/users/" . $user->id), 0777, true);
        }

        // retrieve uploaded image
        // 1   Qua si prende il file nuovo dal form, quello che ho caricato io dopo calcola md5
        $newImage = $request->file('avatar');

        // calculate hash

        // UNSECURE with md5
        // 2   Dopo preso il file ne calcola md5,e va a finire in newImageHash
        //  $newImageHash = md5_file($newImage); QUESTO NON VA BENE è DA CAMBIARE !!!IMPORTANTE!!!

        // SECURE with sha56 ALGORITMO GIUSTO DA UTILIZZARE !!!IMPORTANTE!!!
        // Quindi il mio image hash lo calcoliamo  con SHA 256 
        // Ci sono anche sha1 SCONSIGLIATISSIMO
        // sha512  --  sha384 -- sha256 SICURI  

        $newImageHash = hash_file('sha256', $newImage);

        // compare hash
        // 3  Poi lo confronta se questo hash è uguale a user avatar,lui per trovare la corrispondenza con il file realmente caricato, ache il nome del file a quel HASH
        // Siccome questo confronto avviene proprio per verificare l'uguaglianza succede che l'hash che si trova in newImageHash è uguale a user avatar l'hash che ho come immagine del profilo, mi dira "Image not update same" ossia sono le stesse
        // Quindi dobbiamo cambiare ALGORITMO
        if ($newImageHash == $user->avatar) {
            return redirect()->back()->with('message', 'Image not updated, same');
        }

        // Define the path to store the image
        $path = "images/users/" . $user->id;

        Storage::deleteDirectory($path);

        // Store the image in the defined path
        $filePath = $newImage->storeAs($path, $newImageHash, 'public');

        // save new user avatar name
        $user->avatar = $newImageHash;
        $user->save();

        return redirect()->back()->with('message', 'Image updated');

        // 4 Alla fine lanciamo il comando php artisan config:publish hashing e avremo il file hashing.php
        // VADO SU FILE hashing.php
    }

    //FINE APPUNTI PUNTO 12 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////7


    public function download(Request $request)
    {
        return response()->download(
            storage_path('app/private/' . $request->get('filename'))
        );
    }
}
