<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // if(DB::table('user')->where('cpf','in', ['74445189716','74445189715'])) return;
        DB::table('user')->insert([
            'name' => Str::random(10),
            'colaborador_id' => 1, // Substitua pelo ID real de um colaborador
            'email' => Str::random(10).'@gmail.com',
            'cpf' => '74445189715',
            'created_by' => 'Seeder',
            'updated_by' => null,
            'active' => 1,
            
            'created_at' => Carbon::now(),
            'updated_at' => null,
        ], [
            'name' => Str::random(10),
            'colaborador_id' => 2, // Substitua pelo ID real de um colaborador
            'email' => Str::random(10).'@gmail.com',
            'cpf' => '74445189716',
            'created_by' => 'Seeder',
            'updated_by' => null,
            'active' => 1,
            
            'created_at' => Carbon::now(),
            'updated_at' => null,
        ]);
    }
}
