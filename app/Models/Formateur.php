<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Formateur extends Model
{
    protected $fillable = ['matricule', 'nom', 'prenom', 'email', 'telephone', 'specialite'];

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'formateur_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getNomCompletAttribute(): string
    {
        return strtoupper($this->nom) . ' ' . $this->prenom;
    }
}
