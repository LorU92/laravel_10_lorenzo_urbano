<x-layout>
    
    <!-- navbar -->
    <x-navbar></x-navbar>
    <!-- header -->
    <div class="container-fluid header-container">
        <div class="row">
            <x-hdtitle></x-hdtitle>
        </div>
    </div>
    
    {{-- reindirizzare un messaggio dopo l'inserimento corretto del prodotto --}}
    @if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif
    
    <!-- codice per mostrare errori di validazioni -->
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    
    <!-- REGISTER titolo -->
    <section class="container-fluid">
        <h1 class="evento-custom">REGISTRATI</h1>
        <div class="linea"></div>
        <!-- REGISTRATI -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                {{-- FORM --}}
                {{-- ELEMENTI LATO BACKEND DI UN FORM:
                NEGLI INPUT
                1. ATTRIBUTO NAME - ETICHETTA
                NEL TAG DI APERTURA DEL FORM
                2. ATTRIBUTO METHOD - VALORE GET O POST 
                3. ATTRIBUTO ACTION - VALORE ROTTA DELLA FUNZIONE CHE DEVE SCATTARE NEL MOMENTO IN CUI IL CLIENTE CLICCA IL BOTTONE / SI RICHIAMA ATTRAVERSO LA ROTTA POST. NON RICHIAMI DIRETTAMENTE LA LOGICA (CONTROLLER) MA LA ROTTA.
                4. ATTIBUTO ENCTYPE - CONSENTE PASSAGGIO DI DATI COMPLESSI COME I FILE
                csrf (cross site request forgery--}}
                
                <form class="p-5 my-5 form-custom rounded" 
                method="POST" 
                action="{{route('register')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label form-label-custom">NOME</label>
                        <input type="text" class="form-control form-control-custom" id="name" placeholder="" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" aria-describedby="emailHelp"  name="email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">PASSWORD</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">CONFERMA PASSWORD</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-button-custom form-label-custom">REGISTRATI</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- footer -->
        <x-footer></x-footer>
        
    </x-layout>