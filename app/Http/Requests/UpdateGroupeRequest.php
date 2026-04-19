<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $groupeId = $this->groupe->id;

        return [
            'code'       => ['required', 'string', 'max:255', "unique:groupes,code,{$groupeId}"],
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'annee'      => ['required', 'in:1,2'],
        ];
    }
}
