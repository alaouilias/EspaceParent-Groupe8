<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $table = 'affectation';

    protected $primaryKey = 'id_affectation';

    public $timestamps = false;

    protected $fillable = [
        'id_enseignant',
        'id_classe',
        'id_matiere'
    ];

    public function enseignant()
    {
        return $this->belongsTo(
            Enseignant::class,
            'id_enseignant',
            'id_enseignant'
        );
    }

    public function classe()
    {
        return $this->belongsTo(
            Classe::class,
            'id_classe',
            'id_classe'
        );
    }

    public function matiere()
    {
        return $this->belongsTo(
            Matiere::class,
            'id_matiere',
            'id_matiere'
        );
    }

    public function evaluations()
    {
        return $this->hasMany(
            Evaluation::class,
            'id_affectation',
            'id_affectation'
        );
    }

    public function emploisTemps()
    {
        return $this->hasMany(
            EmploiTemps::class,
            'id_affectation',
            'id_affectation'
        );
    }
}