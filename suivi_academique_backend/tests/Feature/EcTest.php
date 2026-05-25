<?php

namespace Tests\Feature;

use App\Models\Ec;
use App\Models\Ue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EcTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_ec(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->get('/ecs');

        $response->assertStatus(200);
    }

    public function test_create_ec(): void
    {
        $ec = Ec::factory()->make();
        $ue = Ue::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlJPMm5jOTZqb2dQWjVRZ1hvMXFTdEE9PSIsInZhbHVlIjoiRWx4bEd2b0ZRM2FudncyUUZnZEhORGZtckNJMytGTkN5Ylowd1lzdjhhalk4SnB1U0l5M3VOZlFoek0zbzNDWVFUYVlraEt0b0dzUnBFQVZkS0dFZjFlRGZBamYrM3hMYmZaSGhDMmxGRW9DN2RBS0hySEJEMnBHbnpUSXBHcHgiLCJtYWMiOiI2NjE1MmFlN2Y1MTU4NTBmY2VlZmVmNTJjZDhlNGZmZDQ5MWM4ZjI4M2RlOWY5ZTAxNjQ2NjIxOTFjMjQzYjEwIiwidGFnIjoiIn0'
        ])->post('/ecs', [
                    'code_ec' => $ec->code_ec,
                    'label_ec' => $ec->label_ec,
                    'desc_ec' => $ec->desc_ec,
                    'nbh_ec' => $ec->nbh_ec,
                    'nbc_ec' => $ec->nbc_ec,
                    'code_ue' => $ue->code_ue,
                ]);

        if ($response->status() !== 201) {
            dd($response->json(), $response->content());
        }

        $response->assertStatus(201);
    }

    public function test_update_ec(): void
    {
        $ec = Ec::factory()->create();
        $ue = Ue::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->put('ecs/' . $ec->code_ec, [
                    'code_ec' => $ec->code_ec,
                    'label_ec' => $ec->label_ec,
                    'desc_ec' => $ec->desc_ec,
                    'nbh_ec' => $ec->nbh_ec,
                    'nbc_ec' => $ec->nbc_ec,
                    'code_ue' => $ue->code_ue,
                ]);

        $response->assertStatus(200);
    }

    public function test_delete_ec(): void
    {
        $ec = Ec::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->delete('ecs/' . $ec->code_ec);

        $response->assertStatus(200);
    }
}
