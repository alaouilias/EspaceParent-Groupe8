<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $table = 'absence';

    protected $primaryKey = 'id_absence';

    public $timestamps = false;

    protected $fillable = [
        'date_absence',
        'motif',
        'justifiee',
        'id_eleve'
    ];

    public function eleve()
    {
        return $this->belongsTo(
            Eleve::class,
            'id_eleve',
            'id_eleve'
        );
    }
}