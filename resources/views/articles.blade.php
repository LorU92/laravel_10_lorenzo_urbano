<x-layout>
    <!-- navbar -->
    <x-navbar></x-navbar>
    <!-- header -->
    <div class="container-fluid header-container">
        <div class="row">
            <x-hdtitle></x-hdtitle>
        </div>
    </div>
    <!-- section articoli -->
    <section class="container-fluid">
        <h1 class="evento-custom">ARTICOLI</h1>
        <!-- articoli row -->
        <div class="row">
            <div class="linea"></div>
            @foreach($articlesall as $articleall)
                
            <x-article
            {{-- passare una variabile dal controller al componente. --}}
            :articleall="$articleall">
            </x-article>

            @endforeach
            <div class="linea"></div>
        </div>
        </section>
        <!-- footer -->
        <x-footer></x-footer>
        
    </x-layout>