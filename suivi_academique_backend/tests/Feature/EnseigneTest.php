<?php

namespace Tests\Feature;

use App\Models\Enseigne;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EnseigneTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_enseigne(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->get('/enseignes');

        $response->assertStatus(200);
    }

    public function test_create_enseigne(): void
    {
        $enseigne = Enseigne::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
        ])->post('/enseignes', [
                    'code_pers' => $enseigne->code_pers,
                    'code_ec' => $enseigne->code_ec,
                ]);

        $response->assertStatus(201);
    }
    
    public function test_update_enseigne(): void
    {
        $enseigne = Enseigne::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->put('enseignes/' . $enseigne->code_ec . '/' . $enseigne->code_pers, [
            'code_pers' => $enseigne->code_pers,
            'code_ec' => $enseigne->code_ec,
        ]);

        $response->assertStatus(200);
    }

    public function test_delete_enseigne(): void
    {
        $enseigne = Enseigne::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->delete('enseignes/' . $enseigne->code_ec . '/' . $enseigne->code_pers);

        $response->assertStatus(200);
    }
}
