<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Models\Contact;

class contactController extends Controller
{
    public function contattaci(){
        return view('contattaci');
    }

    public function thankYou(){
        return view('thankyou');
    }

    public function submit(Request $request){
        // dd($request->all());

        // SALVO IN VARIABILI I DATI INSERITI DALL'UTENTE 
        $name = $request->input('userName');
        $email = $request->input('userEmail');
        $message = $request->input('userMessage');

                // MIGRAZIONE E MODELLI 
                    Contact::create([
                    // valore del campo (modello) => valore da attribuire al campo (valore del form in name = "")
                        'name' => $name, 
                        'email' => $email,
                        'message' => $message
                    ]);
            
        // SPEDIRE MAIL ALL'UTENTE
            // Manda la mail a $email e spedisci il contenuto di ContactMail(dati utili per la view di risposta)
            Mail::to($email)->send(new ContactMail($name, $email, $message));

        // REINDIRIZZATI AD UNA NUOVA PAGINA
            return redirect()->route('thankyou.page');

        // RENDIRIZZATI AD UNA PAGINA CON AVVISO 
            // return redirect()->route('homepage')->with('status', 'mail inviata con successo');
    }
}


// PROCEDIMENTI 

// SPEDIRE MAIL
// procedimento:
    // 1. creare route di richiesta utente POST 
    // 2. creare view form con name="", in form -> method="GET o POST", action="rotta" - @csrf ricordati
    // 3. creare controller e recupero i dati dal form salvandoli in una variabile Request (php artisan make:controller nomecontroller)
    // 4. creare mail (php artisan make:mail ContactMail) in cui creare delle variabili pubbliche con relativa chiave, procedere con il costruttore per attribuire il valore alle variabili pubbliche con i dati inseriti dall'utente in questo modo posso utilizzare tali dati nella view mail
    // 5. a quel punto nel controller spediamo la mail to(email inserita dall'utente) e crea un oggetto con gli attributi del form da passere al costruttore della contactMail

// quindi il flusso diventa
// ROUTE -> FORM -> REQUEST -> CONTROLLER -> MAIL CLASS -> INVIO MAIL -> pagina thank you


// MODELLI E MIGRAZIONE
// procedimento:
    // 0. modificare i dati del database su .env
    // 1. crea la migrazione ovvero table con i dati del form
    // 2. crea il model con i dati di quella tabella per lavorare in laravel
    // 3. a quel punto si torna in controller e recupero i dati dal form salvandoli in una variabile Request
    // 4. salvi i dati nel model in questo caso Product - MASS ASSIGNMENT - valorizzando le chiavi messe a disposizione dal modello che sono quelli delle colonne della tabella e attribuisco i valori ovvero le variabili in cui ho salvato i dati che ha inserito l'utente.

// Quindi il flusso diventa
// FORM -> REQUEST -> SALVATAGGIO SU DB -> INVIO MAIL -> pagina thank you
