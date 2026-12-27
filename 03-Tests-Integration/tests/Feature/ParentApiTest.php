<?php

namespace Tests\Feature;

use App\Models\ParentModel;
use App\Models\Enseignant;
use App\Models\Message;
use Database\Seeders\ApiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ApiDemoSeeder::class);
    }

    private function parentDemo(int $n): ParentModel
    {
        return ParentModel::where('email', "parent{$n}@example.test")->firstOrFail();
    }

    private function headers(): array
    {
        $token = $this->parentDemo(1)->createToken('test')->plainTextToken;
        return ['Authorization' => 'Bearer '.$token];
    }

    public function test_login_and_hidden_password(): void
    {
        $this->postJson('/api/login', ['email' => 'parent1@example.test', 'password' => 'Demo123456!'])
            ->assertOk()->assertJsonStructure(['token', 'parent'])
            ->assertJsonMissingPath('parent.mot_de_passe');
    }

    public function test_wrong_password(): void
    {
        $this->postJson('/api/login', ['email' => 'parent1@example.test', 'password' => 'incorrect'])
            ->assertUnauthorized();
    }

    public function test_token_required(): void
    {
        $this->getJson('/api/eleves')->assertUnauthorized();
    }

    public function test_parent_reads_own_data(): void
    {
        $headers = $this->headers();
        $id = $this->parentDemo(1)->eleves()->firstOrFail()->id_eleve;
        $this->getJson('/api/profil', $headers)->assertOk()->assertJsonMissingPath('mot_de_passe');
        $this->getJson('/api/eleves', $headers)->assertOk()->assertJsonCount(1);
        $this->getJson("/api/eleves/{$id}", $headers)->assertOk();
        $this->getJson("/api/eleves/{$id}/notes", $headers)->assertOk()->assertJsonPath('moyenne', 16);
        $this->getJson("/api/eleves/{$id}/absences", $headers)->assertOk()->assertJsonCount(1);
        $this->getJson("/api/eleves/{$id}/emploi-temps", $headers)->assertOk()->assertJsonCount(1);
        $this->getJson('/api/annonces', $headers)->assertOk()->assertJsonCount(1);
        $this->getJson('/api/enseignants', $headers)->assertOk()->assertJsonCount(1);
    }

    public function test_other_family_is_inaccessible(): void
    {
        $id = $this->parentDemo(2)->eleves()->firstOrFail()->id_eleve;
        $headers = $this->headers();
        foreach (['', '/notes', '/absences', '/emploi-temps'] as $suffix) {
            $this->getJson("/api/eleves/{$id}{$suffix}", $headers)->assertNotFound();
        }
    }

    public function test_send_message(): void
    {
        $parent = $this->parentDemo(1);
        $enseignant = Enseignant::where('email', 'prof1@example.test')->firstOrFail();
        $headers = $this->headers();
        $this->postJson('/api/messages', [
            'id_enseignant' => $enseignant->id_enseignant,
            'id_parent' => $this->parentDemo(2)->id_parent,
            'sujet' => 'Rendez-vous', 'contenu' => 'Bonjour.',
        ], $headers)->assertCreated()->assertJsonPath('id_parent', $parent->id_parent);
        $this->assertDatabaseHas('message', ['id_parent' => $parent->id_parent, 'sujet' => 'Rendez-vous']);
        $this->getJson('/api/messages', $headers)->assertOk()->assertJsonCount(1);
    }

    public function test_unrelated_teacher_is_forbidden(): void
    {
        $enseignant = Enseignant::where('email', 'prof2@example.test')->firstOrFail();
        $this->postJson('/api/messages', [
            'id_enseignant' => $enseignant->id_enseignant,
            'sujet' => 'Bonjour', 'contenu' => 'Message.',
        ], $this->headers())->assertForbidden();
    }

    public function test_invalid_message(): void
    {
        $this->postJson('/api/messages', [], $this->headers())->assertUnprocessable();
    }

    public function test_logout_revokes_token(): void
    {
        $headers = $this->headers();
        $this->postJson('/api/logout', [], $headers)->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        // Réinitialiser les guards : nouvelle requête indépendante.
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/eleves', $headers)->assertUnauthorized();
    }

    public function test_expired_token_is_rejected(): void
    {
        $token = $this->parentDemo(1)->createToken('expired', ['*'], now()->subMinute())->plainTextToken;
        $this->withToken($token)->getJson('/api/eleves')->assertUnauthorized();
    }

    public function test_class_announcements_teachers_and_messages_are_scoped(): void
    {
        $parent = $this->parentDemo(1);
        $other = $this->parentDemo(2);
        $classe = $parent->eleves()->firstOrFail()->id_classe;
        $prof = Enseignant::where('email', 'prof1@example.test')->firstOrFail();
        $otherProf = Enseignant::where('email', 'prof2@example.test')->firstOrFail();
        Message::create([
            'id_parent' => $other->id_parent,
            'id_enseignant' => $otherProf->id_enseignant,
            'sujet' => 'Interdit pour le premier parent',
            'contenu' => 'Donnée privée',
            'date_envoi' => now(),
        ]);

        $headers = $this->headers();
        $this->getJson('/api/annonces', $headers)->assertOk()
            ->assertJsonCount(1)->assertJsonPath('0.id_classe', $classe);
        $this->getJson('/api/enseignants', $headers)->assertOk()
            ->assertJsonCount(1)->assertJsonPath('0.id_enseignant', $prof->id_enseignant);
        $this->getJson('/api/messages', $headers)->assertOk()->assertJsonCount(0);
    }

    public function test_invalid_login_input_returns_validation_error(): void
    {
        $this->postJson('/api/login', ['email' => 'incorrect'])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
    }
}
