<?php

namespace App\Http\Requests;

use App\Models\Livre;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class EnregistrerLivreApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Gate::allows('create', Livre::class);
        }

        return Gate::allows('update', $this->route('livre'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'titre' => [$presence, 'string', 'max:120'],
            'resume' => ['sometimes', 'nullable', 'string', 'max:255'],
            'genre' => [$presence, 'string', 'max:50'],
            'auteur_id' => [$presence, 'integer', 'exists:auteurs,id'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
