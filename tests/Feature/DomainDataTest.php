<?php

namespace Tests\Feature;

use App\Models\{Affectation, Eleve, Enseignant, Evaluation, Matiere, Note, ParentModel};
use Database\Seeders\ApiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DomainDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_official_thirteen_domain_tables_and_token_table_exist(): void
    {
        foreach ([
            'parent', 'eleve', 'parent_eleve', 'classe', 'enseignant',
            'matiere', 'affectation', 'evaluation', 'note', 'absence',
            'message', 'annonce', 'emploi_temps', 'personal_access_tokens',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table manquante : {$table}");
        }
    }

    public function test_parent_student_relationship_is_bidirectional_and_scoped(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $parent = ParentModel::where('email', 'parent1@example.test')->firstOrFail();
        $other = ParentModel::where('email', 'parent2@example.test')->firstOrFail();

        $eleve = $parent->eleves()->firstOrFail();
        $this->assertSame(1, $parent->eleves()->count());
        $this->assertTrue($eleve->parents()->where('parent.id_parent', $parent->id_parent)->exists());
        $this->assertFalse($other->eleves()->where('eleve.id_eleve', $eleve->id_eleve)->exists());
    }

    public function test_weighted_average_normalizes_different_scales(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $eleve = ParentModel::where('email', 'parent1@example.test')->firstOrFail()->eleves()->firstOrFail();
        $enseignant = Enseignant::where('email', 'prof1@example.test')->firstOrFail();
        $matiere = Matiere::create(['nom_matiere' => 'Physique Démo', 'coefficient' => 3]);

        $affectation = Affectation::create([
            'id_enseignant' => $enseignant->id_enseignant,
            'id_classe' => $eleve->id_classe,
            'id_matiere' => $matiere->id_matiere,
        ]);
        $evaluation = Evaluation::create([
            'titre' => 'Contrôle sur 40',
            'date_evaluation' => '2026-12-10',
            'bareme' => 40,
            'id_affectation' => $affectation->id_affectation,
        ]);
        Note::create([
            'id_eleve' => $eleve->id_eleve,
            'id_evaluation' => $evaluation->id_evaluation,
            'valeur' => 30,
        ]);

        // (16*2 + (30/40*20)*3) / (2+3) = 15,4
        $this->assertEqualsWithDelta(15.4, $eleve->moyenne(), 0.0001);
    }

    public function test_empty_average_returns_zero_in_model_and_null_in_api(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $parent = ParentModel::where('email', 'parent1@example.test')->firstOrFail();
        $eleve = $parent->eleves()->firstOrFail();
        $eleve->notes()->delete();

        $this->assertEquals(0, $eleve->moyenne());
        $token = $parent->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson("/api/eleves/{$eleve->id_eleve}/notes")
            ->assertOk()->assertJsonPath('notes', [])->assertJsonPath('moyenne', null);
    }
}
