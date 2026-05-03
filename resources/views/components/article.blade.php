            <div class="col-12 col-md-2 eventotitle-custom">
                <div>
                    <img src="{{Storage::url($articleall->imgArticle)}}" class="card-img-top" alt="...">
                </div>
            </div>
            <div class="col-12 col-md-5 eventotitle-custom">
                <h1 class="titleevento">{{$articleall->titleArticle}}</h1>
                <h3 class="sottotitleevento">{{$articleall->subArticle}}</h3>
                <button class="button-news">
                    <a href="#"><h4>LEGGI TUTTO<h4></a>
                    </button>
                </div>
            <div class="col-12 col-md-5 eventotext-custom">{{Str::limit($articleall->textArticle, 300)}}</div>