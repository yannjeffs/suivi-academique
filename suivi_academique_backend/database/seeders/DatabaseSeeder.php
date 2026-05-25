<?php

namespace Database\Seeders;

use App\Models\Ec;
use App\Models\Enseigne;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Personnel;
use App\Models\Programmation;
use App\Models\Salle;
use App\Models\Ue;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Disable foreign key checks

        Filiere::truncate();
        Niveau::truncate();
        Ue::truncate();
        Ec::truncate();
        Personnel::truncate();
        Enseigne::truncate();
        Salle::truncate();
        Programmation::truncate();*/

        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Enable foreign key checks
        // User::factory(10)->create();
        Filiere::factory(2)->create();
        Niveau::factory(2)->create();
        Ue::factory(5)->create();
        Ec::factory(10)->create();
        Personnel::factory(3)->create();
        Salle::factory(5)->create();
        Enseigne::factory(8)->create();
        $personnels = Personnel::all();
        $ecs = Ec::all();
        foreach($personnels as $personnel) {
            $selectedEcs = $ecs->random(rand(1, 4)); // Each personnel teaches between 1 and 4 ECs
            foreach($selectedEcs as $ec) {
                Enseigne::firstOrCreate([
                    'code_pers' => $personnel->code_pers,
                    'code_ec' => $ec->code_ec,
                ]);
            }
        }

        Programmation::factory(10)->create();
    }
}
