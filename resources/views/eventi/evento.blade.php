<x-layout>

    <!-- navbar -->
    <x-navbar></x-navbar>
    <!-- header -->
    <div class="container-fluid header-container">
        <div class="row">
            <x-hdtitle></x-hdtitle>
        </div>
    </div>
    <!-- eventi -->
    <section class="container-fluid">
         <div class="row">
                <div class="linea"></div>
                <div class="col-12 col-md-6 eventotitle-custom">
                    <h1 class="titleevento">{!!$evento['titolo']!!}</h1>
                    <h3 class="sottotitleevento">{{$evento['sottotitolo']}}</h3>
                </div>
                <div class="col-12 col-md-6 eventotext-custom">{{$evento['testo']}}</div>
            <div class="linea"></div>
         </div>  
         
     <!-- footer -->
    <x-footer></x-footer>     

</x-layout>