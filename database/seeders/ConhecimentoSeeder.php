<?php 

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConhecimentoSeeder extends Seeder
{
    public function run()
    {
        // Inserir registros na tabela 'conhecimento_classe'
        $classeId = DB::table('conhecimento_classe')->insertGetId([
            'nome' => 'Classe A',
            'created_by' => 'Seeder',
            'updated_by' => 'Seeder',
            'active' => 1,
            'deleted' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Inserir registros na tabela 'conhecimento_nivel'
        $nivelId = DB::table('conhecimento_nivel')->insertGetId([
            'grau' => 'Nível Iniciante',
            'multiplicador' => 1,
            'created_by' => 'Seeder',
            'updated_by' => 'Seeder',
            'active' => 1,
            'deleted' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Inserir 5 registros na tabela 'conhecimento'
        $conhecimentos = [];
        for ($i = 1; $i <= 5; $i++) {
            $conhecimentos[] = [
                'nome' => 'Conhecimento ' . $i,
                'descricao' => 'Descrição do Conhecimento ' . $i,
                'dificuldade' => 3.5 + $i,
                'classe_id' => $classeId,
                'nivel_id' => $nivelId,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('conhecimento')->insert($conhecimentos);
    }
}
