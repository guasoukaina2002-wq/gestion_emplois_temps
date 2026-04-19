<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Filiere extends Model
{
    protected $fillable = ['nom', 'niveau', 'parent_id'];

    public function groupes(): HasMany
    {
        return $this->hasMany(Groupe::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Filiere::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Filiere::class, 'parent_id');
    }
}
