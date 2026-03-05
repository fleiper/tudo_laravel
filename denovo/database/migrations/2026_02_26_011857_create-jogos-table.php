<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        //A migration está upando dentro da tebela do .ENV uma tabela, depois inserido as colunas existentes da tabela
        Schema::create('jogos', function (Blueprint $table) {
            //id é especial por ser chave primaria autoincrementada
            $table->id();

            $table->string('nome', 40);
            $table->string('descricao', 100);
            $table->string('imagem', 500);
            $table->double('valor', 10,2);

            $table->timestamps(); 
            //Esse comando adiciona automaticamente duas colunas na tabela do banco de dados:
             //created_at	Marca quando o registro foi criado
            //updated_at	Marca quando o registro foi atualizado
        });
    }

    //desfaz tudo do UP (geralmente apagando tabelas/colunas)
    public function down(): void {}
};
