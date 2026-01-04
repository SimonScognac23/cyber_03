<?php 

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\HtmlFilterService;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request, HtmlFilterService $htmlFilterService)
    {
        // UNSECURE
        $articles = Article::latest()->where('published', true)->take(6)->get();

        // SECURE
        // $articles = $htmlFilterService->filterHtmlCollectionByField($articles,'content');

        if ($request->wantsJson()) {
            return response()->json($articles);
        }

        return view('articles.index', compact('articles'));
    }

    public function search(Request $request)
    {

    //---------APPUNTI PUNTO 22-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
       

        //APPUNTI  PUNTO 22  --> ("title like '%{$request->search}%'") <-- Questo crea molti problemi, è da evitare, quindi l'aver messo direttamente l'input esterno nella  QUERY e non averlo validato..ecc
        //  // UNSECURE
        //  $articles = Article::where("title like '%{$request->search}%'")->get();
        

        // SECURE APPUNTI PUNTO 22 VERSIONE CORRETTA, USANDO ORM, PERCHE L' ORM riesce a capire se i valori che gli arrivano è un valore corretto, se non è corretto , fa l'escape e li cerca

        $validatedData = $request->validate(['search' => 'required|string|max:255']); // Consigliato, per far entrare dei parametri selezionati e non sono stati eseguiti, grazie a l'ORM

         $articles = Article::where('title', 'LIKE', "%{$request->search}%")
                             ->orWhere('content', 'LIKE', "%{$request->search}%")
                             ->get();

        return view('articles.index', compact('articles'));
    }

    // FINE APPUNTI PUNTO
    //  22 --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    // UNSECURE
    public function show(Article $article, Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json($article);
        }

        return view('articles.show', compact('article'));
    }

    // SECURE
    // public function show(Article $article, Request $request, HtmlFilterService $htmlFilterService)
    // {
    //     $article->content = $htmlFilterService->filterHtml($article->content);
    //     if ($request->wantsJson()) {
    //         return response()->json($article);
    //     }
    //
    //     return view('articles.show', compact('article'));
    // }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request /*, HtmlFilterService $htmlFilterService*/)
    {
        // UNSECURE
        $articleData = $request->all();

        // SECURE
        // $articleData['content'] = $htmlFilterService->filterHtml($articleData['content']);

        if (!key_exists('user_id', $articleData)) {
            $articleData['user_id'] = Auth::id();
        }

        $article = Article::create($articleData);

        if ($request->wantsJson()) {
            return response()->json($article, 201);
        }

        return redirect()->route('articles.index');
    }

    // APPUNTI PUNTO 5  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Questa funzione restituisce semplicemente la pagina con il form, ma io voglio bloccare questo comportamento mettendoci un controllo

    // Se l' auth id, quindi ID dell'utente loggato NON è uguale a l'user ID o NON sei un admin non puoi fare la ricerca dell'url

    // Ovviamente l' Hacker non si arrende scrive lui un articolo, ovviamente non è pubblicato, l'articolo arriva agli amministratori,
    // gli amministratori lo pubblicano, l'hacker lo vede, vede di conseguenza i bottini edit e delete e va a esplorare un po la logica,
    // tramite ispeziona elemento, e prova a modificare la rotta dell'articolo ad esempio article/23 prova a mettere article 24
    // Quindi ( l'Hacker ) dal suo ispeziona elemento cambia gli articoli e li riscrive, e ovviamente non sono i suoi
    // Per evitare questo dobbiamo modificare l' UPDATE, ossia la rotta che riceve la chiamata PUT in ArticleController.php
    // VEDI APPUNTI PUNTO 6

    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id && !Auth::user()->isAdmin()) {
            return redirect()->route('articles.index')->with('message', 'Not authorized');
        }

        return view('articles.edit', compact('article'));
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // FINE APPUNTI PUNTO 5  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // APPUNTI PUNTO 6  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    public function update(Request $request, Article $article /*, HtmlFilterService $htmlFilterService*/)
    {
        // Anche qui bisogna mettere lo stesso controllo come in PUNTO 5
        if (Auth::id() !== $article->user_id && !Auth::user()->isAdmin()) {
            return redirect()->route('articles.index')->with('message', 'Not authorized');
        }

        // UNSECURE
        $articleData = $request->all();

        // SECURE
        // $articleData['content'] = $htmlFilterService->filterHtml($articleData['content']);

        $article->update($articleData);

        if ($request->wantsJson()) {
            return response()->json($article, 200);
        }

        return redirect()->route('articles.show', $article);
    }

    // Ovviamente se l'Hacker vuole elmnarlo basta che su url scrive article/25/delete e per evitare ciò andiamo in ArticleController.php
    // Vedi APPUNTI PUNTO 7

    // FINE APPUNTI PUNTO 6  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // APPUNTI PUNTO 7 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function destroy(Article $article, Request $request)
    {
        // SECURE  METODO DA UTILIZZARE

        // Dopo dobbiamo fare una miglioria sulla vista in SHOW.BLADE.php vedi APPUNI PUNTO 7
        // perchè le operazioni critiche tipo la DESTROY non bisogna mai farle in get
        // perche potrebbero essere vittime di attacchi CSRF
        if (Auth::id() !== $article->user_id) {
            return redirect()->route('articles.show', $article)->with('message', 'Not authorized');
        }

        $article->delete();

        if ($request->wantsJson()) {
            return response()->json(null, 204);
        }

        return redirect()->route('articles.index')->with('message', 'Article deleted successfully');
    }
}

// FINE APPUNTI PUNTO 6  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

