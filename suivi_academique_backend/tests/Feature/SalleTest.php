<?php

namespace Tests\Feature;

use App\Models\Salle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalleTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // INDEX
    // =========================================================================

    /** @test */
    public function it_returns_all_salles()
    {
        Salle::factory()->count(3)->create();

        $response = $this->getJson('/salles');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    // =========================================================================
    // STORE
    // =========================================================================

    /** @test */
    public function it_creates_a_salle_with_valid_data()
    {
        $payload = [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ];

        $response = $this->postJson('/salles', $payload);

        $response->assertStatus(201)
                 ->assertJsonStructure(['message']);

        $this->assertDatabaseHas('salle', [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ]);
    }

    /** @test */
    public function it_creates_a_salle_with_statut_non_disponible()
    {
        $payload = [
            'num_salle'  => 'B202',
            'contenance' => 50,
            'statut'     => 'NON DISPONIBLE',
        ];

        $response = $this->postJson('/salles', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('salle', ['statut' => 'NON DISPONIBLE']);
    }

    /** @test */
    public function it_fails_to_create_salle_with_missing_num_salle()
    {
        $payload = [
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ];

        $response = $this->postJson('/salles', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_salle_with_missing_contenance()
    {
        $payload = [
            'num_salle' => 'A101',
            'statut'    => 'DISPONIBLE',
        ];

        $response = $this->postJson('/salles', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_salle_with_invalid_statut()
    {
        $payload = [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'INVALIDE',
        ];

        $response = $this->postJson('/salles', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_create_salle_with_duplicate_num_salle()
    {
        Salle::factory()->create(['num_salle' => 'A101']);

        $payload = [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ];

        $response = $this->postJson('/api/salles', $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    // =========================================================================
    // SHOW
    // =========================================================================

    /** @test */
    public function it_returns_a_salle_by_id()
    {
        $salle = Salle::factory()->create();

        $response = $this->getJson("/salles/{$salle->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Salle récupérée avec succès']);
    }

    /** @test */
    public function it_returns_404_when_salle_not_found()
    {
        $response = $this->getJson('/salles/9999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['message' => fn($value) => str_contains($value, 'Salle non existente')]);
    }

    // =========================================================================
    // UPDATE
    // =========================================================================

    /** @test */
    public function it_updates_a_salle_with_valid_data()
    {
        $salle = Salle::factory()->create([
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ]);

        $payload = [
            'num_salle'  => 'A101-MAJ',
            'contenance' => 50,
            'statut'     => 'NON DISPONIBLE',
        ];

        $response = $this->putJson("/salles/{$salle->id}", $payload);

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Salle mise à jour avec succès']);

        $this->assertDatabaseHas('salle', [
            'id'         => $salle->id,
            'num_salle'  => 'A101-MAJ',
            'contenance' => 50,
            'statut'     => 'NON DISPONIBLE',
        ]);
    }

    /** @test */
    public function it_returns_404_when_updating_nonexistent_salle()
    {
        $payload = [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'DISPONIBLE',
        ];

        $response = $this->putJson('/salles/9999', $payload);

        $response->assertStatus(404)
                 ->assertJsonFragment(['message' => fn($value) => str_contains($value, 'Salle non existente')]);
    }

    /** @test */
    public function it_fails_to_update_salle_with_invalid_statut()
    {
        $salle = Salle::factory()->create();

        $payload = [
            'num_salle'  => 'A101',
            'contenance' => 30,
            'statut'     => 'INVALIDE',
        ];

        $response = $this->putJson("/salles/{$salle->id}", $payload);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    /** @test */
    public function it_fails_to_update_salle_with_missing_fields()
    {
        $salle = Salle::factory()->create();

        $response = $this->putJson("/salles/{$salle->id}", []);

        $response->assertStatus(500)
                 ->assertJsonStructure(['message']);
    }

    // =========================================================================
    // DESTROY
    // =========================================================================

    /** @test */
    public function it_deletes_an_existing_salle()
    {
        $salle = Salle::factory()->create();

        $response = $this->deleteJson("/salles/{$salle->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Salle supprimée avec succès']);

        $this->assertDatabaseMissing('salle', ['id' => $salle->id]);
    }

    /** @test */
    public function it_returns_404_when_deleting_nonexistent_salle()
    {
        $response = $this->deleteJson('/salles/9999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['message' => fn($value) => str_contains($value, 'Salle non trouvée')]);
    }

    // =========================================================================
    // DOWNLOAD PDF
    // =========================================================================

    /** @test */
    public function it_downloads_pdf_of_salles()
    {
        Salle::factory()->count(3)->create();

        $response = $this->get('/salles/pdf/download');

        $response->assertStatus(200)
                 ->assertHeader('Content-Type', 'application/pdf');
    }

    // =========================================================================
    // VIEW PDF
    // =========================================================================

    /** @test */
    public function it_streams_pdf_of_salles()
    {
        Salle::factory()->count(3)->create();

        $response = $this->get('/salles/pdf/view');

        $response->assertStatus(200)
                 ->assertHeader('Content-Type', 'application/pdf');
    }
}
