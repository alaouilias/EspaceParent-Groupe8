<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $table = 'classe';

    protected $primaryKey = 'id_classe';

    public $timestamps = false;

    protected $fillable = [
        'nom_classe',
        'niveau',
        'annee_scolaire'
    ];

    public function eleves()
    {
        return $this->hasMany(
            Eleve::class,
            'id_classe',
            'id_classe'
        );
    }

    public function affectations()
    {
        return $this->hasMany(
            Affectation::class,
            'id_classe',
            'id_classe'
        );
    }

    public function annonces()
    {
        return $this->hasMany(
            Annonce::class,
            'id_classe',
            'id_classe'
        );
    }
}