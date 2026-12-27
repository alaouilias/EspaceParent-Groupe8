<?php

namespace Database\Seeders;

use App\Models\{ParentModel, Classe, Eleve, Enseignant, Matiere, Affectation, Evaluation, Note, Absence, EmploiTemps, Annonce};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ApiDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new \RuntimeException('Données de démonstration réservées à un environnement local ou de test.');
        }

        DB::transaction(function () {
            $matiere = Matiere::firstOrCreate(['nom_matiere' => 'Mathématiques Démo'], ['coefficient' => 2]);
            foreach ([1, 2] as $i) {
                $parent = ParentModel::firstOrCreate(['email' => "parent{$i}@example.test"], [
                    'nom' => 'Démo', 'prenom' => "Parent {$i}", 'telephone' => '0600000000',
                    'mot_de_passe' => Hash::make('Demo123456!'),
                ]);
                $classe = Classe::firstOrCreate(['nom_classe' => "Démo {$i}", 'annee_scolaire' => '2026/2027'], ['niveau' => 'Collège']);
                $eleve = Eleve::firstOrCreate(['nom' => 'Démo', 'prenom' => "Élève {$i}", 'id_classe' => $classe->id_classe], ['date_naissance' => '2014-01-01']);
                $parent->eleves()->syncWithoutDetaching([$eleve->id_eleve => ['lien_parente' => 'Parent']]);
                $enseignant = Enseignant::firstOrCreate(['email' => "prof{$i}@example.test"], ['nom' => 'Démo', 'prenom' => "Professeur {$i}", 'specialite' => 'Mathématiques']);
                $affectation = Affectation::firstOrCreate(['id_enseignant' => $enseignant->id_enseignant, 'id_classe' => $classe->id_classe, 'id_matiere' => $matiere->id_matiere]);
                $evaluation = Evaluation::firstOrCreate(['titre' => 'Contrôle démo', 'id_affectation' => $affectation->id_affectation], ['date_evaluation' => '2026-12-08', 'bareme' => 20]);
                Note::firstOrCreate(['id_eleve' => $eleve->id_eleve, 'id_evaluation' => $evaluation->id_evaluation], ['valeur' => 16]);
                Absence::firstOrCreate(['id_eleve' => $eleve->id_eleve, 'date_absence' => '2026-12-09'], ['motif' => 'Exemple', 'justifiee' => true]);
                EmploiTemps::firstOrCreate(['id_affectation' => $affectation->id_affectation, 'jour_semaine' => 'Lundi', 'heure_debut' => '08:00:00'], ['heure_fin' => '10:00:00', 'salle' => 'Salle 1']);
                Annonce::firstOrCreate(['id_classe' => $classe->id_classe, 'titre' => 'Réunion démo'], ['contenu' => 'Réunion des parents.', 'date_publication' => '2026-12-14']);
            }
        });
    }
}
