<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjetoResponsavelSeeder extends Seeder
{
    public function run()
    {
        $projetoResponsaveis = [
            [
                'projeto_id' => 1,
                'colaborador_id' => rand(11,15), //trocar para o id que voce criou
                'inicio' => '2023-01-01',
                'fim' => null,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'projeto_id' => 2,
                'colaborador_id' => rand(11,15),//trocar para o id que voce criou
                'inicio' => '2023-01-15',
                'fim' => '2023-02-28',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];

        DB::table('projeto_responsavel')->insert($projetoResponsaveis);
    }
}


