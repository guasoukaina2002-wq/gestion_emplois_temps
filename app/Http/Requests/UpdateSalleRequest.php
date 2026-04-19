<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSalleRequest extends FormRequest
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
        $salleId = $this->salle->id;

        return [
            'code'     => ['required', 'string', 'max:255', "unique:salles,code,{$salleId}"],
            'type'     => ['required', 'string', 'in:SC,SM'],
            'capacite' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
