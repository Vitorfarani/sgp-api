<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClienteSeeder extends Seeder
{
    public function run()
    {
        DB::table('cliente')->insert([
            [
                'nome' => 'Cliente A',
                'email' => 'cliente_a@example.com',
                'telefone' => '1111111111',
                'responsavel' => 'Responsável A',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Cliente B',
                'email' => 'cliente_b@example.com',
                'telefone' => '2222222222',
                'responsavel' => 'Responsável B',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Cliente C',
                'email' => 'cliente_c@example.com',
                'telefone' => '3333333333',
                'responsavel' => 'Responsável C',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Cliente D',
                'email' => 'cliente_d@example.com',
                'telefone' => '4444444444',
                'responsavel' => 'Responsável D',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nome' => 'Cliente E',
                'email' => 'cliente_e@example.com',
                'telefone' => '5555555555',
                'responsavel' => 'Responsável E',
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
