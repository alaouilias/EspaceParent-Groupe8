<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $table = 'note';

    protected $primaryKey = 'id_note';

    public $timestamps = false;

    protected $fillable = [
        'valeur',
        'id_eleve',
        'id_evaluation'
    ];

    public function eleve()
    {
        return $this->belongsTo(
            Eleve::class,
            'id_eleve',
            'id_eleve'
        );
    }

    public function evaluation()
    {
        return $this->belongsTo(
            Evaluation::class,
            'id_evaluation',
            'id_evaluation'
        );
    }
}