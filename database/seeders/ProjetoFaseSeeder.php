<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjetoFaseSeeder extends Seeder
{
    public function run()
    {
        $fases = [
            [
                'descricao' => 'Fase 1',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'descricao' => 'Fase 2',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // Adicione mais fases aqui
        ];

        DB::table('projeto_fase')->insert($fases);
    }
}