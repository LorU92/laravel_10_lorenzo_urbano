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
    
    
    <!-- abut us titolo -->
    <section class="container-fluid">
        <h1 class="evento-custom">SCRIVI IL TUO ARTICOLO</h1>
        <div class="linea"></div>
        <!-- contattaci -->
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
                
                <form class="p-5 my-5 form-custom rounded" method="POST" enctype="multipart/form-data" action="{{route('article.submit')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="userTitleArticle" class="form-label form-label-custom">TITOLO ARTICOLO</label>
                        <input type="text" class="form-control form-control-custom" id="userTitleArticle" placeholder="" name="userTitleArticle">
                    </div>
                    <div class="mb-3">
                        <label for="userSubArticle" class="form-label form-label-custom">SOTTOTITOLO ARTICOLO</label>
                        <input type="text" class="form-control form-control-custom" id="userSubArticle" placeholder="" name="userSubArticle">
                    </div>
                    <div class="mb-3">
                        <label for="userTextArticle" class="form-label form-label-custom">TESTO ARTICOLO</label>
                        <textarea name="userTextArticle" class="form-control form-control-custom" id="userTextArticle" cols="30" rows="10" placeholder=""></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="userImgArticle" class="form-label">INSERISCI IMMAGINE</label>
                        <input type="file" class="form-control" id="userImgArticle" name="userImgArticle">
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-button-custom form-label-custom">CARICA ARTICOLO</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- footer -->
        <x-footer></x-footer>
        
    </x-layout>