<?php

namespace App\Http\Requests;

use App\Models\Seance;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateSeanceRequest extends FormRequest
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
            'groupe_id'    => ['required', 'integer', 'exists:groupes,id'],
            'formateur_id' => ['required', 'integer', 'exists:formateurs,id'],
            'salle_id'     => ['required', 'integer', 'exists:salles,id'],
            'jour'               => ['required', 'string', 'in:lundi,mardi,mercredi,jeudi,vendredi,samedi'],
            'date_debut_semaine' => ['required', 'date'],
            'creneau'            => ['required', 'integer', 'between:1,4'],
        ];
    }

    /**
     * Add additional conflict checks after standard validation, excluding the current seance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $data      = $this->validated();
            $seanceId  = $this->seance->id;

            if (isset($data['date_debut_semaine'])) {
                $dateDebutSemaine = \Carbon\Carbon::parse($data['date_debut_semaine'])->startOfWeek()->toDateString();
            } else {
                return;
            }

            if (isset($data['groupe_id'], $data['date_debut_semaine'], $data['jour'], $data['creneau'])) {
                if (Seance::where('groupe_id', $data['groupe_id'])
                    ->where('date_debut_semaine', $dateDebutSemaine)
                    ->where('jour', $data['jour'])
                    ->where('creneau', $data['creneau'])
                    ->where('id', '!=', $seanceId)
                    ->exists()
                ) {
                    $validator->errors()->add('creneau', 'Ce groupe a déjà une séance sur ce créneau.');
                }
            }

            if (isset($data['formateur_id'], $data['date_debut_semaine'], $data['jour'], $data['creneau'])) {
                if (Seance::where('formateur_id', $data['formateur_id'])
                    ->where('date_debut_semaine', $dateDebutSemaine)
                    ->where('jour', $data['jour'])
                    ->where('creneau', $data['creneau'])
                    ->where('id', '!=', $seanceId)
                    ->exists()
                ) {
                    $validator->errors()->add('creneau', 'Ce formateur enseigne déjà sur ce créneau.');
                }
            }

            if (isset($data['salle_id'], $data['date_debut_semaine'], $data['jour'], $data['creneau'])) {
                if (Seance::where('salle_id', $data['salle_id'])
                    ->where('date_debut_semaine', $dateDebutSemaine)
                    ->where('jour', $data['jour'])
                    ->where('creneau', $data['creneau'])
                    ->where('id', '!=', $seanceId)
                    ->exists()
                ) {
                    $validator->errors()->add('creneau', 'Cette salle est déjà occupée sur ce créneau.');
                }
            }
        });
    }
}
