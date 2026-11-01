<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerLivreRequest extends FormRequest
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
            "titre" => ["required", "string", "max:120"],
            "resume" => ["nullable", "string", "max:255"],
            "genre" => ["required", "string", "max:50"],
            "auteur_id" => ["required", "integer"],
            "image" => ["nullable", "image", 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
