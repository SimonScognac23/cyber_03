<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
// APPUNTI PUNTO 9
// Dobbiamo mettere articles.index per bloccare l'Hacker affinche non possa andare da nessuna parte 
// Ora il middleware lo devo registrare in app.php (bootstrap) vedi APPUNTI PUNTO 10
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!request->user()->isAdmin())
        return redirect()->route('articles.index')->with('message','Not Authorized');
    return $next($request);
    }
}
