<?php

namespace Tests\Feature;

use App\Models\Cours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursTest extends TestCase
{
    use RefreshDatabase;

    private function donnees(array $surcharge = []): array
    {
        return array_merge([
            'matiere' => 'Réseaux',
            'enseignant' => 'M. Diop',
            'salle' => 'Salle 1',
            'jour' => 'Lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '10:00',
        ], $surcharge);
    }

    public function test_la_page_d_accueil_repond(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_on_peut_ajouter_un_cours(): void
    {
        $this->post('/cours', $this->donnees())->assertRedirect('/');

        $this->assertDatabaseHas('cours', ['matiere' => 'Réseaux']);
    }

    public function test_un_cours_sans_matiere_est_refuse(): void
    {
        $this->post('/cours', $this->donnees(['matiere' => '']))
            ->assertSessionHasErrors('matiere');

        $this->assertDatabaseCount('cours', 0);
    }

    public function test_une_heure_invalide_est_refusee(): void
    {
        $this->post('/cours', $this->donnees(['heure_debut' => 'abc']))
            ->assertSessionHasErrors('heure_debut');
    }

    public function test_la_liste_affiche_les_cours(): void
    {
        Cours::create($this->donnees(['matiere' => 'Cryptographie']));

        $this->get('/')->assertSee('Cryptographie');
    }

    public function test_on_peut_supprimer_un_cours(): void
    {
        $cours = Cours::create($this->donnees());

        $this->delete('/cours/' . $cours->id)->assertRedirect('/');

        $this->assertDatabaseMissing('cours', ['id' => $cours->id]);
    }
}
