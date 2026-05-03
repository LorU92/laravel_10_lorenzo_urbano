<x-layout>

    <!-- navbar -->
    <x-navbar></x-navbar>
    <!-- header -->
    <div class="container-fluid header-container">
        <div class="row">
            <x-hdtitle></x-hdtitle>
        </div>
    </div>
    <!-- articolo -->
    <section class="container">
         <div class="row mt-5">
                <div class="linea"></div>
                <div class="col-12 col-md-6 articletitle-custom">
                    <h1 class="titlearticle">{{$persona['name']}}</h1>
                    <h2 class="titlearticle">{{$persona['surname']}}</h2>
                </div>
                <div class="col-12 col-md-6 articletext-custom">
                    <p>{{$persona['ruolo']}}</p>                  
                </div>
            <div class="linea"></div>
         </div>
    </section>       

<!-- footer -->
<x-footer></x-footer>

</x-layout>