<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // questa proprietà protetta definisce i campi del mio modello
    protected $fillable = [
        // denominazione uguale alla descrizione delle colonne della tabella del database di riferimento non al 'name' del form
        'titleArticle',
        'subArticle',
        'textArticle',
        'imgArticle'
    ];
}
