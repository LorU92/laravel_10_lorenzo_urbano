<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Http\Requests\ContactsRequest;

class contactController extends Controller{
    public function contattaci(){
        return view('contattaci');
    }

    public function thankYou(){
        return view('thankyou.thankyou');
    }

    public function submit(ContactsRequest $request){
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

