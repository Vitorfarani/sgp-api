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
                'responsavel_id' => rand(1,5), // Substitua pelo ID real de um colaborador
                'subordinacao_id' => null,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Setor B',
                'sigla' => 'SB',
                'responsavel_id' => rand(1,5), // Substitua pelo ID real de um colaborador
                'subordinacao_id' => null,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        DB::table('setor')->insert($setores);
    }
}
