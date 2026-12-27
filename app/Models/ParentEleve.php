<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentEleve extends Model
{
    protected $table = 'parent_eleve';

    protected $primaryKey = 'id_parent_eleve';

    public $timestamps = false;

    public function parent()
    {
        return $this->belongsTo(
            ParentModel::class,
            'id_parent',
            'id_parent'
        );
    }

    public function eleve()
    {
        return $this->belongsTo(
            Eleve::class,
            'id_eleve',
            'id_eleve'
        );
    }
}