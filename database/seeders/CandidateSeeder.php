<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;

class CandidateSeeder extends Seeder
{
    public function run()
    {
        Candidate::create([
            'name' => 'Alice',
            'party' => 'Party A',
        ]);

        Candidate::create([
            'name' => 'Bob',
            'party' => 'Party B',
        ]);
    }
}