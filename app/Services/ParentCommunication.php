<?php

namespace App\Services;

use App\Models\Affectation;
use App\Models\Enseignant;
use App\Models\Message;
use App\Models\ParentModel;

class ParentCommunication
{
    private function enseignantsAutorises(ParentModel $parent)
    {
        $classes = $parent->eleves()->pluck('eleve.id_classe')->unique();
        return Affectation::whereIn('id_classe', $classes)->select('id_enseignant');
    }

    public function enseignants(ParentModel $parent)
    {
        return Enseignant::whereIn('id_enseignant', $this->enseignantsAutorises($parent))->get();
    }

    public function envoyer(ParentModel $parent, array $data): Message
    {
        abort_unless($this->enseignantsAutorises($parent)
            ->where('id_enseignant', $data['id_enseignant'])->exists(), 403, 'Enseignant non autorisé.');

        return Message::create([
            'id_parent' => $parent->id_parent,
            'id_enseignant' => $data['id_enseignant'],
            'sujet' => $data['sujet'],
            'contenu' => $data['contenu'],
            'date_envoi' => now(),
        ]);
    }

    public static function rules(): array
    {
        return [
            'id_enseignant' => 'required|integer|exists:enseignant,id_enseignant',
            'sujet' => 'required|string|max:255',
            'contenu' => 'required|string|max:5000',
        ];
    }
}
