<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFormateurRequest extends FormRequest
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
        $formateurId = $this->formateur->id;

        return [
            'matricule'  => ['required', 'string', 'max:255', "unique:formateurs,matricule,{$formateurId}"],
            'nom'        => ['required', 'string', 'max:255'],
            'prenom'     => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', "unique:formateurs,email,{$formateurId}"],
            'telephone'  => ['nullable', 'string', 'max:20'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ];
    }
}
