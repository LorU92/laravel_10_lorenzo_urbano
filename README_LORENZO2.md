# FORTIFY

 - E' un pacchetto (libreria - insieme di funzioni e logiche) first pary di Laravel (specifico per Laravel) e serve a gestire l'autentificazione

    - Per autentificazione intendiamo un sistema di accesso e registrazione al nostro sito

    INSTALLAZIONE
    - Installazione -> seguiremo tutti i procedimenti (https://laravel.com/docs/13.x/fortify#main-content)
        0. disattivare avast antivirus
        
        1. composer require laravel/fortify
        -installazione delle dipendenze di php
        2. php artisan fortify:install
            - abbiamo reso disponibili al nostro progetto dei file di configurazione e delle logiche di Fortify per poter effettuare delle modifiche al composrtamentod di base di Fortify:
                - app/action
                - providers-> nuovo file
                - config ->nuovo file
                - database/migrations ->nuova migrazione integrando delle colonne a users
        - lancia la migrazione e quindi aggiorniamo il database
        3. php artisan migrate

    Comando per vedere tutte le rotte
    - php artisan route:list

    REGISTRAZIONE
    - Andiamo a definire nel fortifyServiceProvider la logica per poter visualizzare il form di registrazione
    - Copiamo la logica di questo link (https://laravel.com/docs/13.x/fortify#registration)
    - Creiamo in views la cartella auth con dentro il file register.blade.php
    - Utiliziamo il comando per vedere tutte le rotte (php artisan route:list) per vedere le rotte del nostro progetto e recuperare quelle di Fortify GET e POST di register

    - modifichiamo il form di registrazione secondo le indicazioni di registrazione di Laravel
    - per reindirizzare al click del button "registra" andare in config/fortify e cambiare HOME PATCH: 'home' => 'percorso view', 

    -LOGOUT
    - creiamo un tasto logout in modo che l'utente in sessione vien slogatto.
        - attraverso la rotta logout (POST) fornita da fortify
        - creiamo il tasto logout utilizzando il tag form

    -ACCESSO/LOGIN
    - Andiamo a definire nel fortifyServiceProvider la logica per poter visualizzare il form di accesso
    - Copiamo la logica di questo link (https://laravel.com/docs/13.x/fortify#authentication)
    - Creiamo in views la cartella auth con dentro il file login.blade.php

        Passaggio successivo:
        -in navbar gestire i tasti login/logout/registati e crea prodotto visibile o meno
        @auth/@endauth - @guest/@endguest
            @auth / @endauth - contenuto visibile solo se l'utente è autenticato
            @guest / @endguest - contenutoà visibile solo se l'utente non è autenticato

# Middlewar
    - logiche che io scelgo di interpretare a determinate richieste
        - 'auth' - alias middleware che controlla se l'utente è autenticato
            - il middleware controlla le rotte che vogliamo siano navigabili solo all'utente autenticato
            ->Middleware('auth');
        

# CRUD

C -> Create
R -> Read
U -> Update
D -> Delete

- 4 operazioni di base che si possono effettuare in un Database
    
    comdando imposrtante
    php artisan make:model Nomemodello -mcr
    - creami il modello, la migrazione, controllee associato e le risorse del controller 

1. Scriviamo la migrazione con la struttura della nostra tabella
2. definiamo nel model i fillable
