<div class="linea"></div>
<div class="col-12 col-md-6 eventotitle-custom">
    <h1 class="titleevento">{!!$titolo!!}</h1>
    <h3 class="sottotitleevento">{{$sottotitolo}}</h3>
    <button class="button-news">
        <a href="{{route('eventiDettaglio', ['_idEventi'=>$id])}}" ><h4>LEGGI TUTTO<h4></a>
        </button>
    </div>
    <div class="col-12 col-md-6 eventotext-custom">{{$testo}}</div>