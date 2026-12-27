<?php

namespace Tests\Feature;

use App\Models\ParentModel;
use App\Models\Enseignant;
use App\Models\Message;
use Database\Seeders\ApiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected(): void
    {
        $this->get('/parents')->assertRedirect('/login');
    }

    public function test_parent_login_and_logout(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $parent = ParentModel::where('email', 'parent1@example.test')->firstOrFail();

        $this->post('/login', ['email' => $parent->email, 'password' => 'Demo123456!'])
            ->assertRedirect('/parents')->assertSessionHas('parent_id', $parent->id_parent);
        $this->get('/parents')->assertOk()->assertSee($parent->email);
        $this->get('/eleves')->assertOk()->assertSee('Élève 1')->assertDontSee('Élève 2');
        $this->get('/notes')->assertOk()->assertSee('Mathématiques Démo');
        $this->get('/absences')->assertOk()->assertSee('Élève 1')->assertDontSee('Élève 2');
        $this->get('/emploi-temps')->assertOk()->assertSee('Professeur 1')->assertDontSee('Professeur 2');
        $this->get('/annonces')->assertOk();
        $this->get('/messages')->assertOk();
        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing('parent_id');
        $this->get('/parents')->assertRedirect('/login');
    }

    public function test_wrong_password_does_not_create_web_session(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $this->from('/login')->post('/login', [
            'email' => 'parent1@example.test', 'password' => 'incorrect',
        ])->assertRedirect('/login')->assertSessionMissing('parent_id');
    }

    public function test_web_parent_cannot_read_other_family_messages(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $parent = ParentModel::where('email', 'parent1@example.test')->firstOrFail();
        $other = ParentModel::where('email', 'parent2@example.test')->firstOrFail();
        $teacher = Enseignant::where('email', 'prof2@example.test')->firstOrFail();
        Message::create([
            'id_parent' => $other->id_parent,
            'id_enseignant' => $teacher->id_enseignant,
            'sujet' => 'Sujet privé autre famille',
            'contenu' => 'Message privé',
            'date_envoi' => now(),
        ]);
        $this->withSession(['parent_id' => $parent->id_parent])
            ->get('/messages')->assertOk()->assertDontSee('Sujet privé autre famille');
    }

    public function test_web_message_can_only_be_sent_to_authorized_teacher(): void
    {
        $this->seed(ApiDemoSeeder::class);
        $parent = ParentModel::where('email', 'parent1@example.test')->firstOrFail();
        $teacher = Enseignant::where('email', 'prof1@example.test')->firstOrFail();
        $otherTeacher = Enseignant::where('email', 'prof2@example.test')->firstOrFail();

        $this->withSession(['parent_id' => $parent->id_parent])
            ->post('/messages', [
               'id_enseignant' => $teacher->id_enseignant, 'sujet' => 'Demande Web',
               'contenu' => 'Bonjour.',
            ])->assertRedirect('/messages');
        $this->assertDatabaseHas('message', [
            'id_parent' => $parent->id_parent, 'id_enseignant' => $teacher->id_enseignant,
            'sujet' => 'Demande Web',
        ]);

        $this->post('/messages', [
            'id_enseignant' => $otherTeacher->id_enseignant, 'sujet' => 'Interdit',
            'contenu' => 'Bonjour.',
        ])->assertForbidden();
        $this->assertDatabaseMissing('message', ['sujet' => 'Interdit']);
    }
}
