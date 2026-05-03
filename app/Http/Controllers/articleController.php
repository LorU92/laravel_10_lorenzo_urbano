<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Http\Requests\ArticlesRequest;

class articleController extends Controller{

    public function createArticles(){
        return view('createarticles');
    }

    public function Articles(){
        return view('articles');
    }

    // metodo della rotta POST
    public function submitArticle(ArticlesRequest $request){

        
        // SALVO IN VARIABILI I DATI INSERITI DALL'UTENTE 
        $_titleArticle = $request->input('userTitleArticle');
        $_subArticle = $request->input('userSubArticle');
        $_textArticle = $request->input('userTextArticle');

        // VALIDAZIONE IMMAGINE (FILE)
            // se non inserita popola la variabile con NULL
            $_imgArticle = null;
            // Altrimenti (if) $imgArticle vine popolato con:
                if ($request->file('userImgArticle')){
                $_imgArticle = $request
                    ->file('userImgArticle') //cattura upload 
                    ->store('userimgArticle', 'public'); // salva il file nel percorso 'storage/app/public/img'
            }

        // MASS ASSIGNMENT
        // CREAZIONE DELLA RIGA (RECORD) DI TABLE
                // valore del campo (modello) => variabile relativa al valore del form in name = "")
        Article::create([
                'titleArticle' => $_titleArticle,
                'subArticle' => $_subArticle,
                'textArticle' => $_textArticle,
                'imgArticle' => $_imgArticle
        ]);

        // ritorna nella pagina precedente in cui stavi e se il prodotto viene inserito esce un avviso con prodotto inserito -> andare nella view e copiare il codice di laravel - Redirecting With Flashed Session Data
        return redirect()->back()->with('message', 'Prodotto inserito');
    }

    // UTILIZZARE I DATI DELLA TABLE IN UNA VISTA (ARTICOLI)
    public function articlespage(){

        // recuperare tutti i records nel db e salvo in variabile 
        $articlesall = Article::all();

        return view('articles', ['articlesall' => $articlesall]);
    }

}
