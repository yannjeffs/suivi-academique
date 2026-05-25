<?php

namespace Tests\Feature;

use App\Models\Filiere;
use Tests\TestCase;

class FiliereTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_filiere(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->get('/filieres');

        $response->assertStatus(200);
    }

    public function test_create_filiere(): void
    {
        $filiere = Filiere::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->post('/filieres', [
            'code_filiere' => $filiere->code_filiere,
            'label_filiere' => $filiere->label_filiere,
            'desc_filiere' => $filiere->desc_filiere,
        ]);

        $response->assertStatus(201);
    }

    public function test_update_filiere(): void
    {
        $filiere = Filiere::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->put('filieres/' . $filiere->code_filiere, [
            'code_filiere' => $filiere->code_filiere,
            'label_filiere' => $filiere->label_filiere,
            'desc_filiere' => $filiere->desc_filiere,
        ]);

        if ($response->status() !== 200) {
            dd($response->json(), $response->content());
        }

        $response->assertStatus(200);
    }

    public function test_delete_filiere(): void
    {
        $filiere = Filiere::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->delete('filieres/' . $filiere->code_filiere);

        $response->assertStatus(200);
    }
}
