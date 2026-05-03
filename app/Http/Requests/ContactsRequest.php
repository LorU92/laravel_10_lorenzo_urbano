<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'userName' => 'required', 
            'userEmail' => 'required', 
            'userMessage' => 'required', 
        ];
    }

    // Override (sovrascriviamo) del metodo message per modificare i messaggi di errore 
    public function messages(){

        // array chiave valore
        // chiave - regola da validare (nomedelcampo.regoladavalidare)
        // valore - il messaggio che appare se quella non è stata rispettata
        return[
            'userName.required' => ' INSERISCI NOME',
            'userEmail.required' => ' INSERISCI EMAIL',
            'userMessage.required' => ' INSERISCI MESSAGGIO',
        ];
    }
}
