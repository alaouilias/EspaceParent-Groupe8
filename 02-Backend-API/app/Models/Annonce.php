<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    protected $table = 'annonce';

    protected $primaryKey = 'id_annonce';

    public $timestamps = false;

    protected $fillable = [
        'titre',
        'contenu',
        'date_publication',
        'id_classe'
    ];

    public function classe()
    {
        return $this->belongsTo(
            Classe::class,
            'id_classe',
            'id_classe'
        );
    }
}