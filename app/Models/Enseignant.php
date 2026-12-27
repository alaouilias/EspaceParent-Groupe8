<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $table = 'enseignant';

    protected $primaryKey = 'id_enseignant';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'specialite'
    ];

    public function affectations()
    {
        return $this->hasMany(
            Affectation::class,
            'id_enseignant',
            'id_enseignant'
        );
    }
}