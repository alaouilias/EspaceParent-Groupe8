<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiTemps extends Model
{
    protected $table = 'emploi_temps';

    protected $primaryKey = 'id_seance';

    public $timestamps = false;

    protected $fillable = [
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'salle',
        'id_affectation'
    ];

    public function affectation()
    {
        return $this->belongsTo(
            Affectation::class,
            'id_affectation',
            'id_affectation'
        );
    }
}