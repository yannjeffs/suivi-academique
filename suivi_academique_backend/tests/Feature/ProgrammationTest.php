<?php

namespace Tests\Feature;

use App\Models\Ec;
use App\Models\Personnel;
use App\Models\Programmation;
use App\Models\Salle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgrammationTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // HELPERS — Création des dépendances requises par les validations exists:
    // =========================================================================

    /**
     * Crée un payload valide en s'appuyant sur des enregistrements réels en BDD.
     */
    private function validPayload(array $overrides = []): array
    {
        $ec        = Ec::factory()->create();
        $salle     = Salle::factory()->create(['statut' => 'DISPONIBLE']);
        $personnel = Personnel::factory()->create();

        return array_merge([
            'code_ec'    => $ec->code_ec,
            'num_salle'  => $salle->num_salle,
            'code_pers'  => $personnel->code_pers,
            'date'       => '2025-09-01',
            'date_debut' => '2025-09-01 08:00:00',
            'date_fin'   => '2025-09-01 10:00:00',
            'nbre_heure' => 2,
            'statut'     => 'EN ATTENTE',
        ], $overrides);
    }

    // =========================================================================
    // INDEX
    // =========================================================================

    /** @test */
    public function it_returns_all_programmations()
    {
        Programmation::factory()->count(3)->create();

        $response = $this->getJson('/programmations');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /** @test */
    public function it_returns_empty_array_when_no_programmations_exist()
    {
        $response = $this->getJson('/programmations');

        $response->assertStatus(200)
                 ->assertJson([]);
    }

    // =========================================================================
    // STORE
    // =========================================================================

    /** @test */
    public function it_creates_a_programmation_with_valid_data()
    {
        $payload = $this->validPayload();

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(201)
                 ->assertJsonStructure(['message']);

        $this->assertDatabaseHas('programmation', [
            'code_ec'   => $payload['code_ec'],
            'num_salle' => $payload['num_salle'],
            'statut'    => 'EN ATTENTE',
        ]);
    }

    /** @test */
    public function it_creates_a_programmation_with_statut_en_cours()
    {
        $payload = $this->validPayload(['statut' => 'EN COURS']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('programmation', ['statut' => 'EN COURS']);
    }

    /** @test */
    public function it_creates_a_programmation_with_statut_achever()
    {
        $payload = $this->validPayload(['statut' => 'ACHEVER']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('programmation', ['statut' => 'ACHEVER']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_missing_code_ec()
    {
        $payload = $this->validPayload();
        unset($payload['code_ec']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_nonexistent_code_ec()
    {
        $payload = $this->validPayload(['code_ec' => 'INEXISTANT']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_nonexistent_num_salle()
    {
        $payload = $this->validPayload(['num_salle' => 'SALLE_INEXISTANTE']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_nonexistent_code_pers()
    {
        $payload = $this->validPayload(['code_pers' => 'PERS_INEXISTANT']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_invalid_date_format()
    {
        $payload = $this->validPayload(['date' => 'pas-une-date']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_when_date_fin_before_date_debut()
    {
        $payload = $this->validPayload([
            'date_debut' => '2025-09-01 10:00:00',
            'date_fin'   => '2025-09-01 08:00:00', // antérieure à date_debut
        ]);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_invalid_statut()
    {
        $payload = $this->validPayload(['statut' => 'INVALIDE']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_missing_statut()
    {
        $payload = $this->validPayload();
        unset($payload['statut']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_programmation_with_non_integer_nbre_heure()
    {
        $payload = $this->validPayload(['nbre_heure' => 'deux']);

        $response = $this->postJson('/programmations', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    // =========================================================================
    // SHOW
    // ⚠️  Bug connu : la méthode show() est vide, elle ne retourne rien
    //     Le test reflète le comportement actuel
    // =========================================================================

    /** @test */
    public function it_returns_null_response_on_show_due_to_empty_method()
    {
        // ⚠️ Ce test échouera une fois show() implémenté
        // Remplacer par assertStatus(200) + assertJsonStructure après implémentation
        $programmation = Programmation::factory()->create();

        $response = $this->getJson("/programmations/{$programmation->id}");

        // La méthode vide retourne une réponse vide (pas de return = null converti en 200 vide)
        $response->assertStatus(200);
        $this->assertEmpty($response->getContent());
    }

    /** @test */
    public function it_returns_404_when_show_programmation_not_found()
    {
        $response = $this->getJson('/programmations/9999');

        $response->assertStatus(404);
    }

    // =========================================================================
    // UPDATE
    // =========================================================================

    /** @test */
    public function it_updates_a_programmation_with_valid_data()
    {
        $programmation = Programmation::factory()->create();
        $payload       = $this->validPayload(['statut' => 'EN COURS']);

        $response = $this->putJson("/programmations/{$programmation->id}", $payload);

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Programmation mise à jour avec succès']);

        $this->assertDatabaseHas('programmation', [
            'id'     => $programmation->id,
            'statut' => 'EN COURS',
        ]);
    }

    /** @test */
    public function it_updates_a_programmation_with_partial_data()
    {
        // L'update n'a pas de champs required, tous sont optionnels
        $programmation = Programmation::factory()->create(['statut' => 'EN ATTENTE']);

        $response = $this->putJson("/programmations/{$programmation->id}", [
            'statut' => 'ACHEVER',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Programmation mise à jour avec succès']);

        $this->assertDatabaseHas('programmation', [
            'id'     => $programmation->id,
            'statut' => 'ACHEVER',
        ]);
    }

    /** @test */
    public function it_returns_404_when_updating_nonexistent_programmation()
    {
        $response = $this->putJson('/programmations/9999', [
            'statut' => 'EN COURS',
        ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function it_fails_to_update_programmation_with_invalid_statut()
    {
        $programmation = Programmation::factory()->create();

        $response = $this->putJson("/programmations/{$programmation->id}", [
            'statut' => 'STATUT_INVALIDE',
        ]);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_update_programmation_when_date_fin_before_date_debut()
    {
        $programmation = Programmation::factory()->create();

        $response = $this->putJson("/programmations/{$programmation->id}", [
            'date_debut' => '2025-09-01 10:00:00',
            'date_fin'   => '2025-09-01 08:00:00',
        ]);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_update_programmation_with_nonexistent_code_ec()
    {
        $programmation = Programmation::factory()->create();

        $response = $this->putJson("/programmations/{$programmation->id}", [
            'code_ec' => 'EC_INEXISTANT',
        ]);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_update_programmation_with_non_integer_nbre_heure()
    {
        $programmation = Programmation::factory()->create();

        $response = $this->putJson("/programmations/{$programmation->id}", [
            'nbre_heure' => 'trois',
        ]);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    // =========================================================================
    // DESTROY
    // =========================================================================

    /** @test */
    public function it_deletes_an_existing_programmation()
    {
        $programmation = Programmation::factory()->create();

        $response = $this->deleteJson("programmations/{$programmation->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Programmation supprimée avec succès']);

        $this->assertDatabaseMissing('programmation', ['id' => $programmation->id]);
    }

    /** @test */
    public function it_returns_404_when_deleting_nonexistent_programmation()
    {
        $response = $this->deleteJson('/programmations/9999');

        $response->assertStatus(404);
    }
}
