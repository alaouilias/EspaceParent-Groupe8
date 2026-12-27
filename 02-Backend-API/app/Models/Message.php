<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';

    protected $primaryKey = 'id_message';

    public $timestamps = false;

    protected $fillable = [
        'sujet',
        'contenu',
        'date_envoi',
        'id_parent',
        'id_enseignant'
    ];

    public function parent()
    {
        return $this->belongsTo(
            ParentModel::class,
            'id_parent',
            'id_parent'
        );
    }

    public function enseignant()
    {
        return $this->belongsTo(
            Enseignant::class,
            'id_enseignant',
            'id_enseignant'
        );
    }
}