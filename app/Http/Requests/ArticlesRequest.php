<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticlesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; 
        //modifico questo booleano da false a true
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        // array chiave valore 
        //chiave - campo input da validare
        //valore - regola che vuoi validare. con | aggiunta di regola
        return [
            'userTitleArticle' => 'required', 
            'userSubArticle' => 'required', 
            'userTextArticle' => 'required', 
        ];
    }

    // Override (sovrascriviamo) del metodo message per modificare i messaggi di errore 
    public function messages(){

        // array chiave valore
        // chiave - regola da validare (nomedelcampo.regoladavalidare)
        // valore - il messaggio che appare se quella non è stata rispettata
        return[
            'userTitleArticle.required' => ' INSERISCI TITOLO',
            'userSubArticle.required' => ' INSERISCI SOTTOTITOLO',
            'userTextArticle.required' => ' INSERISCI ARTICOLO',
        ];
    }
}
