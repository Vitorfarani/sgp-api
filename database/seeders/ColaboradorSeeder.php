<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColaboradorSeeder extends Seeder
{
    public function run()
    {
        $colaboradores = [];
        for ($i = 1; $i <= 5; $i++) {
            $colaboradores[] = [
                'nome' => 'Colaborador ' . $i,
                'email' => 'colaborador' . $i . '@exemplo.com',
                'cpf' => '1234567890' . $i,
                'pr' => 'PR' . $i,
                'nascimento' => Carbon::now()->subYears(rand(18, 60)),
                'setor_id' => null, // Substitua pelos IDs reais de setores 
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('colaborador')->insert($colaboradores);
    }
}
