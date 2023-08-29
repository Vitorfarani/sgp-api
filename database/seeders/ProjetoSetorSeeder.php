<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProjetoSetorSeeder extends Seeder
{
    public function run()
    {
        $projetoSetores = [
            [
                'projeto_id' => rand(1,5),
                'setor_id' => rand(1,2),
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
                'projeto_id' => rand(1,5),
                'setor_id' => rand(1,2),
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

        DB::table('projeto_setor')->insert($projetoSetores);
    }
}
