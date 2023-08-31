<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstall extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->__table_user();
        $this->__table_afastamento();
        $this->__table_afastamento_tipo();
        $this->__table_cliente();
        $this->__table_colaborador();
        $this->__table_colaborador_conhecimento();
        $this->__table_colaborador_vinculo_hist();
        $this->__table_conhecimento();
        $this->__table_conhecimento_classe();
        $this->__table_conhecimento_nivel();
        $this->__table_dias_trabalho();
        $this->__table_diretorias();
        $this->__table_empresa();
        $this->__table_ferias();
        $this->__table_funcao();
        $this->__table_inatividade();
        $this->__table_projeto();
        $this->__table_projeto_conhecimento();
        $this->__table_projeto_fase();
        $this->__table_projeto_responsavel();
        $this->__table_projeto_setor();
        $this->__table_projeto_status();
        $this->__table_setor();
        $this->__table_status();
        $this->__table_tarefa();
        $this->__table_tarefa_base();
        $this->__table_tarefa_classe();
        $this->__table_tarefa_dificuldade();
        $this->__table_tarefa_execucao();
        $this->__table_tarefa_interrupcao();
        $this->__table_vinculo();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //there's no down on this migration
    }

    function __table_user(){

        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('cpf')->unique();
            $table->string('thumbnail')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->string('updated_by_user')->nullable();
            $table->boolean('active', true);
        });
    }

    function __table_afastamento(){

        Schema::create('afastamento', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('tipo_afastamento_id')->nullable()->index();
            $table->unsignedInteger('colaborador_id')->nullable()->index();
            $table->dateTime('inicio');
            $table->dateTime('fim')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_afastamento_tipo(){

        Schema::create('afastamento_tipo', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 45);
            $table->timestamps();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
        });
    }

    function __table_cliente(){

        Schema::create('cliente', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 155);
            $table->string('email', 155);
            $table->string('telefone', 45);
            $table->string('responsavel', 155);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_colaborador(){

        Schema::create('colaborador', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 150);
            $table->string('email', 150);
            $table->string('cpf', 11);
            $table->string('pr', 45);
            $table->date('nascimento');
            $table->unsignedInteger('setor_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_colaborador_conhecimento(){

        Schema::create('colaborador_conhecimento', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('colaborador_id')->nullable()->index();
            $table->unsignedInteger('conhecimento_id')->nullable()->index();
            $table->unsignedInteger('nivel_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_colaborador_vinculo_hist(){

        Schema::create('colaborador_vinculo_hist', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('id_colaborador')->nullable()->index();
            $table->unsignedInteger('id_vinculo')->nullable()->index();
            $table->enum('status', ['Atual', 'Histórico'])->nullable();
            $table->dateTime('data_inicio')->nullable();
            $table->dateTime('data_fim')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_conhecimento(){

        Schema::create('conhecimento', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 150);
            $table->string('descricao', 150);
            $table->float('dificuldade');
            $table->unsignedInteger('classe_id')->nullable()->index();
            $table->unsignedInteger('nivel_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_conhecimento_classe(){

        Schema::create('conhecimento_classe', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 45);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_conhecimento_nivel(){

        Schema::create('conhecimento_nivel', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('grau', 45);
            $table->float('multiplicador')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_dias_trabalho(){

        Schema::create('dias_trabalho', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('id_colaborador_vinculo_hist')->nullable()->index();
            $table->tinyInteger('segunda')->nullable();
            $table->tinyInteger('terca')->nullable();
            $table->tinyInteger('quarta')->nullable();
            $table->tinyInteger('quinta')->nullable();
            $table->tinyInteger('sexta')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_diretorias(){

        Schema::create('diretorias', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 45);
            $table->string('sigla', 45);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_empresa(){

        Schema::create('empresa', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 255)->nullable();
            $table->string('endereco', 255)->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_ferias(){

        Schema::create('ferias', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('colaborador_id')->nullable()->index();
            $table->date('inicio');
            $table->date('fim');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_funcao(){

        Schema::create('funcao', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 255)->nullable();
            $table->text('descricao')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_inatividade(){

        Schema::create('inatividade', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->dateTime('data');
            $table->string('nome', 255);
            $table->enum('tipo', ['F', 'P', 'R'])->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto(){

        Schema::create('projeto', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('cliente_id')->nullable()->index();
            $table->unsignedInteger('setor_cliente_id')->nullable()->index();
            $table->unsignedInteger('projeto_status_id')->nullable()->index();
            $table->unsignedInteger('fase_id')->nullable()->index();
            $table->string('contato_nome', 225)->nullable();
            $table->string('contato_email', 155)->nullable();
            $table->string('contato_telefone', 45)->nullable();
            $table->string('nome', 150);
            $table->string('descricao', 255);
            $table->string('sei', 45)->nullable();
            $table->string('hml_banco', 45)->nullable();
            $table->string('hml_ip', 45)->nullable();
            $table->string('prd_banco', 45)->nullable();
            $table->string('prd_ip', 45)->nullable();
            $table->string('hml_servidor', 45)->nullable();
            $table->string('repositorio', 45)->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto_conhecimento(){

        Schema::create('projeto_conhecimento', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('projeto_id')->nullable()->index();
            $table->unsignedInteger('conhecimento_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto_fase(){

        Schema::create('projeto_fase', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('descricao', 100)->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto_responsavel(){

        Schema::create('projeto_responsavel', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('projeto_id')->nullable()->index();
            $table->unsignedInteger('colaborador_id')->nullable()->index();
            $table->date('inicio');
            $table->date('fim')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto_setor(){

        Schema::create('projeto_setor', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('projeto_id')->nullable()->index();
            $table->unsignedInteger('setor_id')->nullable()->index();
            $table->date('inicio');
            $table->date('fim')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_projeto_status(){

        Schema::create('projeto_status', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('descricao', 255)->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_setor(){

        Schema::create('setor', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 45)->notNull();
            $table->string('sigla', 45)->notNull();
            $table->unsignedInteger('responsavel')->nullable()->index();
            $table->unsignedInteger('subordinacao')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_status(){

        Schema::create('status', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('situacao', 255)->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa(){

        Schema::create('tarefa', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('projeto_id')->nullable()->index();
            $table->unsignedInteger('tarefa_base_id')->nullable()->index();
            $table->unsignedInteger('conhecimento_id')->nullable()->index();
            $table->unsignedInteger('status_id')->nullable()->index();
            $table->unsignedInteger('dificuldade_id')->nullable()->index();
            $table->string('descricao', 255)->notNull();
            $table->integer('tempo_determinado')->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa_base(){

        Schema::create('tarefa_base', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('descricao', 500)->notNull();
            $table->integer('tempo')->nullable();
            $table->unsignedInteger('tarefa_base_classe_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa_classe(){

        Schema::create('tarefa_classe', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('nome', 45)->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa_dificuldade(){

        Schema::create('tarefa_dificuldade', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->string('dificuldade', 45)->notNull();
            $table->float('coeficiente', 8, 2)->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa_execucao(){

        Schema::create('tarefa_execucao', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('tarefa_id')->nullable()->index();
            $table->unsignedInteger('colaborador_id')->nullable()->index();
            $table->dateTime('dt_inicio_programado')->nullable();
            $table->dateTime('dt_fim_programado')->nullable();
            $table->dateTime('dt_inicio_real')->nullable();
            $table->dateTime('dt_fim_real')->nullable();
            $table->integer('tempo_exec_tarefa')->nullable();
            $table->unsignedInteger('status_exec_tarefa_id')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_tarefa_interrupcao(){

        Schema::create('tarefa_interrupcao', function (Blueprint $table) {
            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->unsignedInteger('tarefa_execucao_id')->nullable()->index();
            $table->dateTime('dt_execucao')->notNull();
            $table->string('motivo', 225)->notNull();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }

    function __table_vinculo(){

        Schema::create('vinculo', function (Blueprint $table) {

            $table->unsignedInteger('id', 10)->autoIncrement();
            $table->integer('carga_horaria')->notNull();
            $table->unsignedInteger('id_empresa')->nullable()->index();
            $table->unsignedInteger('id_funcao')->nullable()->index();
            $table->unsignedInteger('id_setor')->nullable()->index();
            $table->dateTime('data_inicio')->nullable();
            $table->dateTime('data_fim')->nullable();
            $table->tinyInteger('trabalha_todos_dias')->nullable()->index();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->boolean('active', true);
            $table->boolean('deleted', false);
            $table->timestamps();
        });
    }
}
