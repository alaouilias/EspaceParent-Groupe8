<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    protected $table = 'eleve';

    protected $primaryKey = 'id_eleve';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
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

    public function parents()
    {
        return $this->belongsToMany(
            ParentModel::class,
            'parent_eleve',
            'id_eleve',
            'id_parent',
            'id_eleve',
            'id_parent'
        )->withPivot('lien_parente');
    }

    public function notes()
    {
        return $this->hasMany(
            Note::class,
            'id_eleve',
            'id_eleve'
        );
    }
    public function absences()
{
    return $this->hasMany(
        Absence::class,
        'id_eleve',
        'id_eleve'
    );
}

    public function moyenne()
    {
        $notes = $this->notes()
            ->with('evaluation.affectation.matiere')
            ->get();

        $total = 0;
        $totalCoefficient = 0;

        foreach ($notes as $note) {

            $bareme = $note->evaluation->bareme;

            $coefficient = $note->evaluation
                ->affectation->matiere->coefficient;

            if ($bareme > 0) {

                $noteSur20 = ($note->valeur / $bareme) * 20;

                $total += $noteSur20 * $coefficient;

                $totalCoefficient += $coefficient;
            }
        }

        if ($totalCoefficient == 0) {
            return 0;
        }

        return round($total / $totalCoefficient, 2);
    }
}