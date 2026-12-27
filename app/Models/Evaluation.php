<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $table = 'evaluation';

    protected $primaryKey = 'id_evaluation';

    public $timestamps = false;

    protected $fillable = [
        'titre',
        'date_evaluation',
        'bareme',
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

    public function notes()
    {
        return $this->hasMany(
            Note::class,
            'id_evaluation',
            'id_evaluation'
        );
    }
}
