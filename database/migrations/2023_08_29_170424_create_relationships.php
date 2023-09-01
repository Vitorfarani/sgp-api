<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRelationships extends Migration
{
    public function up()
    {
        if (Schema::hasTable('afastamento')) $this->__table_afastamento();
        if (Schema::hasTable('colaborador')) $this->__table_colaborador();
        if (Schema::hasTable('user')) $this->__table_user();
        if (Schema::hasTable('colaborador_conhecimento')) $this->__table_colaborador_conhecimento();
        if (Schema::hasTable('colaborador_vinculo_hist')) $this->__table_colaborador_vinculo_hist();
        if (Schema::hasTable('conhecimento')) $this->__table_conhecimento();
        if (Schema::hasTable('dias_trabalho')) $this->__table_dias_trabalho();
        if (Schema::hasTable('ferias')) $this->__table_ferias();
        if (Schema::hasTable('projeto')) $this->__table_projeto();
        if (Schema::hasTable('projeto_conhecimento')) $this->__table_projeto_conhecimento();
        if (Schema::hasTable('projeto_responsavel')) $this->__table_projeto_responsavel();
        if (Schema::hasTable('projeto_setor')) $this->__table_projeto_setor();
        if (Schema::hasTable('setor')) $this->__table_setor();
        if (Schema::hasTable('tarefa')) $this->__table_tarefa();
        if (Schema::hasTable('tarefa_conhecimento')) $this->__table_tarefa_conhecimento();
        if (Schema::hasTable('tarefa_base')) $this->__table_tarefa_base();
        if (Schema::hasTable('tarefa_execucao')) $this->__table_tarefa_execucao();
        if (Schema::hasTable('tarefa_interrupcao')) $this->__table_tarefa_interrupcao();
        if (Schema::hasTable('vinculo')) $this->__table_vinculo();
    }

    public function down()
    {
        //migration 2 has no down
    }

    public function __table_afastamento()
    {
        Schema::table('afastamento', function (Blueprint $table) {

            $table->foreign('tipo_afastamento_id')->references('id')->on('afastamento_tipo');
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
        });
    }

    public function __table_user()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
        });
    }
    public function __table_colaborador()
    {
        Schema::table('colaborador', function (Blueprint $table) {
            $table->foreign('setor_id')->references('id')->on('setor');
        });
    }

    public function __table_colaborador_conhecimento()
    {
        Schema::table('colaborador_conhecimento', function (Blueprint $table) {
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
            $table->foreign('conhecimento_id')->references('id')->on('conhecimento');
            $table->foreign('conhecimento_nivel_id')->references('id')->on('conhecimento_nivel');
        });
    }

    public function __table_colaborador_vinculo_hist()
    {
        Schema::table('colaborador_vinculo_hist', function (Blueprint $table) {

            $table->foreign('colaborador_id')->references('id')->on('colaborador');
            $table->foreign('vinculo_id')->references('id')->on('vinculo');
        });
    }

    public function __table_conhecimento()
    {
        Schema::table('conhecimento', function (Blueprint $table) {
            $table->foreign('conhecimento_classe_id')->references('id')->on('conhecimento_classe');
            $table->foreign('conhecimento_nivel_id')->references('id')->on('conhecimento_nivel');
        });
    }

    public function __table_dias_trabalho()
    {
        Schema::table('dias_trabalho', function (Blueprint $table) {
            $table->foreign('colaborador_vinculo_hist_id')->references('id')->on('colaborador_vinculo_hist');
        });
    }

    public function __table_ferias()
    {
        Schema::table('ferias', function (Blueprint $table) {
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
        });
    }

    public function __table_projeto()
    {
        Schema::table('projeto', function (Blueprint $table) {

            $table->foreign('cliente_id')->references('id')->on('cliente');
            $table->foreign('setor_cliente_id')->references('id')->on('setor');
            $table->foreign('projeto_status_id')->references('id')->on('projeto_status');
            $table->foreign('projeto_fase_id')->references('id')->on('projeto_fase');
        });
    }

    public function __table_projeto_conhecimento()
    {
        Schema::table('projeto_conhecimento', function (Blueprint $table) {
            $table->foreign('projeto_id')->references('id')->on('projeto');
            $table->foreign('conhecimento_id')->references('id')->on('conhecimento');
        });
    }

    public function __table_projeto_responsavel()
    {
        Schema::table('projeto_responsavel', function (Blueprint $table) {
            $table->foreign('projeto_id')->references('id')->on('projeto');
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
        });
    }

    public function __table_projeto_setor()
    {
        Schema::table('projeto_setor', function (Blueprint $table) {
            $table->foreign('projeto_id')->references('id')->on('projeto');
            $table->foreign('setor_id')->references('id')->on('setor');
        });
    }

    public function __table_setor()
    {
        Schema::table('setor', function (Blueprint $table) {
            $table->foreign('responsavel_id')->references('id')->on('colaborador');
            $table->foreign('subordinacao_id')->references('id')->on('setor');
        });
    }

    public function __table_tarefa()
    {
        Schema::table('tarefa', function (Blueprint $table) {

            $table->foreign('projeto_id')->references('id')->on('projeto');
            $table->foreign('tarefa_base_id')->references('id')->on('tarefa_base');
            $table->foreign('status_id')->references('id')->on('status');
            $table->foreign('dificuldade_id')->references('id')->on('tarefa_dificuldade');
        });
    }
    public function __table_tarefa_conhecimento()
    {
        Schema::table('tarefa_conhecimento', function (Blueprint $table) {
            $table->foreign('tarefa_id')->references('id')->on('tarefa');
            $table->foreign('conhecimento_id')->references('id')->on('conhecimento');
        });
    }
    public function __table_tarefa_base()
    {
        Schema::table('tarefa_base', function (Blueprint $table) {
            $table->foreign('tarefa_base_classe_id')->references('id')->on('tarefa_classe');
        });
    }

    public function __table_tarefa_execucao()
    {
        Schema::table('tarefa_execucao', function (Blueprint $table) {

            $table->foreign('tarefa_id')->references('id')->on('tarefa');
            $table->foreign('colaborador_id')->references('id')->on('colaborador');
            //$table->foreign('status_exec_tarefa_id')->references('id')->on('status_exec_tarefa');
        });
    }

    public function __table_tarefa_interrupcao()
    {
        Schema::table('tarefa_interrupcao', function (Blueprint $table) {
            $table->foreign('tarefa_execucao_id')->references('id')->on('tarefa_execucao');
        });
    }

    public function __table_vinculo()
    {
        Schema::table('vinculo', function (Blueprint $table) {
            $table->foreign('empresa_id')->references('id')->on('empresa');
            $table->foreign('funcao_id')->references('id')->on('funcao');
            $table->foreign('setor_id')->references('id')->on('setor');
        });
    }

}
