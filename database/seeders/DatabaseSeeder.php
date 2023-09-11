<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Danger: A ordem influencia nos relacionamentos, cuidado ao alterar as próximas linhas
        Model::unguard();
        $this->call(ClienteSeeder::class);
        $this->call(ColaboradorSeeder::class);
        $this->call(UserTableSeeder::class);
        $this->call(ConhecimentoSeeder::class);
        $this->call(EmpresaSeeder::class);
        $this->call(SetorSeeder::class);
        $this->call(ProjetoFaseSeeder::class);
        $this->call(ProjetoSeeder::class);
        $this->call(ProjetoConhecimentoSeeder::class);
        $this->call(ProjetoResponsavelSeeder::class);
        $this->call(ProjetoSetorSeeder::class);
        Model::reguard();
    }
}
