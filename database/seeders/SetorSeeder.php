<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SetorSeeder extends Seeder
{
    public function run()
    {
        $setores = [
            [
                'nome' => 'Setor A',
                'sigla' => 'SA',
                'responsavel' => rand(11,15), // Substitua pelo ID real de um colaborador
                'subordinacao' => null,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Setor B',
                'sigla' => 'SB',
                'responsavel' => rand(11,15), // Substitua pelo ID real de um colaborador
                'subordinacao' => null,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        DB::table('setor')->insert($setores);
    }
}
