<?php

namespace Tests\Feature;

use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NiveauTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_niveau(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
        ])->get('/niveaux');

        $response->assertStatus(200);
    }

    public function test_create_niveau(): void{
        $niveau = Niveau::factory()->make();
        $filiere = Filiere::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
        ])->post('/niveaux', [
            'label_niveau' => $niveau->label_niveau,
            'desc_niveau' => $niveau->desc_niveau,
            'code_filiere' => $filiere->code_filiere
        ]);

        $response->assertStatus(201);
    }

    public function test_update_niveau(): void
    {
        $niveau = Niveau::factory()->create();
        $filiere = Filiere::factory()->create();
        $response = $this->withheaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->put('niveaux/' . $niveau->code_niveau, [
            'label_niveau' => $niveau->label_niveau,
            'desc_niveau' => $niveau->desc_niveau,
            'code_filiere' => $filiere->code_filiere
        ]);

        $response->assertStatus(200);
    }

    public function test_delete_niveau(): void
    {
        $niveau = Niveau::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->delete('niveaux/' . $niveau->code_niveau);

        $response->assertStatus(200);
    }
}
