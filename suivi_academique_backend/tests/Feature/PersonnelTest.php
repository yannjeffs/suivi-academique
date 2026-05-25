<?php

namespace Tests\Feature;

use App\Models\Personnel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PersonnelTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_personnel(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->get('/personnels');

        $response->assertStatus(200);
    }

    public function test_create_personnel(): void
    {
        $personnel = Personnel::factory()->make();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2',
            'X-XSRF-TOKEN' => 'eyJpdiI6IlpWakVLa0oyNHVzZXdiMHRHQ2VCb3c9PSIsInZhbHVlIjoiaFVKZXVjREltYlljaFBSWWdxLzdQNzdhQUlZeVhDMlN6NkxvMWtPL2g4S3dEbTZWS1F2Q0g1NFJWdW5WY1d2UWZsbk9KSVE5dnd2QUpyY0c4U2dwVWZTeHpKTlM3aTVWWWhmUEM3VGZPMTFKTXhnQ0U1SUxmU3g0U3hUbFpQS0ciLCJtYWMiOiJiNmFhYTliNzE2MmFkZGVjYzIwYTg1ZGJkZGMwMGE1YThjNThhOGI3ZDcxMzhlZjUzNTkwYmZjNjQ2OWJhNWZkIiwidGFnIjoiIn0'
        ])->post('/personnels', [
            'code_pers' => $personnel->code_pers,
            'nom_pers' => $personnel->nom_pers,
            'prenom_pers' => $personnel->prenom_pers,
            'sexe_pers' => $personnel->sexe_pers,
            'phone_pers' => $personnel->phone_pers,
            'login_pers' => $personnel->login_pers,
            'pwd_pers' => $personnel->pwd_pers,
            'type_pers' => $personnel->type_pers,
        ]);

        $response->assertStatus(201);
    }

    public function test_update_personnel(): void
    {
        $personnel = Personnel::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->put('personnels/' . $personnel->code_pers, [
            'nom_pers' => 'Updated Name',
        ]);

        $response->assertStatus(200);
    }

    public function test_delete_personnel(): void
    {
        $personnel = Personnel::factory()->create();
        $response = $this->withHeaders([
            'Authorization' => 'Bearer' . '4|i6WyqUJXB61wxWVPyPAytyZKx2D7W4HhYZVhkOlu48a873f2'
        ])->delete('personnels/' . $personnel->code_pers);

        $response->assertStatus(200);
    }
}
