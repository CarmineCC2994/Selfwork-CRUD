<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => 'required|string|min:3|max:255',
            'author'  => 'required|string|max:255',
            'content' => 'required|string|min:5',
            'img'     => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'Il nome del ricambio è obbligatorio',
            'title.min'        => 'Il nome del ricambio deve avere almeno 3 caratteri',
            'author.required'  => 'Il campo produttore / autore è obbligatorio',
            'content.required' => 'La descrizione tecnica è obbligatoria',
            'content.min'      => 'La descrizione tecnica deve avere almeno 5 caratteri',
            'img.image'        => 'Il file caricato deve essere un\'immagine',
            'img.max'          => 'L\'immagine non può superare i 2 MB',
        ];
    }
}