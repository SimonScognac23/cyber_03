<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



// APPUNTI PUNTO 14 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            //AGGIUNGIAMO QUESTO PEZZO DI CODICE
            $table->string('salt')->after('password')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // //AGGIUNGIAMO QUESTO PEZZO DI CODICE
            $table->dropColumn('salt');

        });
    }
};

// e ora lanciamo php artisan migrate
// Ora dobbiamo creare una nuova azione di fortify, ora devo modificare il comportamento di login
// e ora creo il nuovo file in app/actions/fortify/AuthenticateUser.php VEDI APPUNTI PUNTO 15


// FINE APPUNTI PUNTO 14 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
