<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    protected $fillable = ['groupe_id', 'formateur_id', 'salle_id', 'date_debut_semaine', 'jour', 'creneau', 'heure_debut', 'heure_fin'];

    protected $casts = [
        'date_debut_semaine' => 'date',
    ];
    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function formateur(): BelongsTo
    {
        return $this->belongsTo(Formateur::class);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    /**
     * Returns [heure_debut, heure_fin] for a given creneau number.
     */
    public static function getCreneauTimes(int $creneau): array
    {
        return match ($creneau) {
            1 => ['08:30', '11:00'],
            2 => ['11:00', '13:30'],
            3 => ['13:30', '16:00'],
            4 => ['16:00', '18:30'],
            default => ['08:30', '11:00'],
        };
    }

    public static function getCreneauLabel(int $creneau): string
    {
        $times = self::getCreneauTimes($creneau);
        return $times[0] . ' – ' . $times[1];
    }

    public static function getJours(): array
    {
        return ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    }
}
