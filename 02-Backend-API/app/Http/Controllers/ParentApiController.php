<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\EmploiTemps;
use App\Models\Message;
use App\Services\ParentCommunication;
use Illuminate\Http\Request;

class ParentApiController extends Controller
{
    public function profil(Request $request)
    {
        return response()->json($request->user());
    }

    // Recherche uniquement parmi les enfants du parent authentifié.
    private function eleveDuParent(Request $request, int $id)
    {
        return $request->user()->eleves()->findOrFail($id);
    }

    private function classesDuParent(Request $request)
    {
        return $request->user()->eleves()->pluck('eleve.id_classe')->unique();
    }

    public function eleves(Request $request)
    {
        return response()->json($request->user()->eleves()->with('classe')->get());
    }

    public function eleve(Request $request, int $id)
    {
        return response()->json($this->eleveDuParent($request, $id)->load('classe'));
    }

    public function notes(Request $request, int $id)
    {
        $eleve = $this->eleveDuParent($request, $id);

        $notes = $eleve->notes()
            ->with('evaluation.affectation.matiere')
            ->get();

        return response()->json([
            'notes' => $notes,
            // Réutilisation de la règle de gestion du modèle Eleve.
            'moyenne' => $notes->isEmpty() ? null : $eleve->moyenne(),
        ]);
    }

    public function absences(Request $request, int $id)
    {
        $eleve = $this->eleveDuParent($request, $id);

        return response()->json($eleve->absences()->orderByDesc('date_absence')->get());
    }

    public function emploiTemps(Request $request, int $id)
    {
        $eleve = $this->eleveDuParent($request, $id);

        $seances = EmploiTemps::with(['affectation.matiere', 'affectation.enseignant'])
            ->whereHas('affectation', function ($query) use ($eleve) {
                $query->where('id_classe', $eleve->id_classe);
            })
            ->orderBy('heure_debut')
            ->get();

        return response()->json($seances);
    }

    public function annonces(Request $request)
    {
        $classes = $this->classesDuParent($request);

        return response()->json(Annonce::with('classe')
            ->whereIn('id_classe', $classes)
            ->orderByDesc('date_publication')
            ->get());
    }

    public function messages(Request $request)
    {
        return response()->json(Message::with('enseignant')
            ->where('id_parent', $request->user()->id_parent)
            ->orderByDesc('date_envoi')
            ->get());
    }

    public function enseignants(Request $request, ParentCommunication $communication)
    {
        return response()->json($communication->enseignants($request->user()));
    }

    public function envoyerMessage(Request $request, ParentCommunication $communication)
    {
        $data = $request->validate(ParentCommunication::rules());
        return response()->json($communication->envoyer($request->user(), $data), 201);
    }
}
