<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_rapport',
        'periode',
        'chemin_fichier',
        'format',
        'statut_generation',
        'generated_at',
        'id_createur',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'id_createur');
    }
}
