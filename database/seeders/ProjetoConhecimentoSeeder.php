<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjetoConhecimentoSeeder extends Seeder
{
    public function run()
    {
        $projetoConhecimentos = [
            [
                'projeto_id' => 1,
                'conhecimento_id' => rand(1,5),
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'projeto_id' => 1,
                'conhecimento_id' => rand(1,5),
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        DB::table('projeto_conhecimento')->insert($projetoConhecimentos);
    }
}

