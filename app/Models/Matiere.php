<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'matiere';

    protected $primaryKey = 'id_matiere';

    public $timestamps = false;

    protected $fillable = [
        'nom_matiere',
        'coefficient'
    ];

    public function affectations()
    {
        return $this->hasMany(
            Affectation::class,
            'id_matiere',
            'id_matiere'
        );
    }
}