<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProjetoSeeder extends Seeder
{
    public function run()
    {
        $projetos = [];
        for ($i = 1; $i <= 5; $i++) {
            $projetos[] = [
                'cliente_id' => rand(1, 5), // Substitua pelos IDs reais de clientes
                'setor_cliente_id' => rand(1, 2), // Substitua pelos IDs reais de setores
                'projeto_status_id' => null, // Substitua pelos IDs reais de status de projeto
                'fase_id' => rand(1, 2), // Substitua pelos IDs reais de fases de projeto
                'contato_nome' => 'Contato ' . $i,
                'contato_email' => 'contato' . $i . '@exemplo.com',
                'contato_telefone' => '123456789' . $i,
                'nome' => 'Projeto ' . $i,
                'descricao' => 'Descrição do Projeto ' . $i,
                'sei' => 'SEI' . $i,
                'hml_banco' => 'HML Banco ' . $i,
                'hml_ip' => 'HML IP ' . $i,
                'prd_banco' => 'PRD Banco ' . $i,
                'prd_ip' => 'PRD IP ' . $i,
                'hml_servidor' => 'HML Servidor ' . $i,
                'repositorio' => 'Repositório ' . $i,
                'created_by' => 'Seeder',
                'updated_by' => 'Seeder',
                'active' => 1,
                'deleted' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('projeto')->insert($projetos);
    }
}
