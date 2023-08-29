<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmpresaSeeder extends Seeder
{
    public function run()
    {
        $empresas = [];
        for ($i = 1; $i <= 5; $i++) {
            $empresas[] = [
                'nome' => 'Empresa ' . $i,
                'endereco' => 'Endereço da Empresa ' . $i,
                'created_by' => 'Seeder '.$i,
                'updated_by' => 'Seeder '.$i,
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('empresa')->insert($empresas);
    }
}
