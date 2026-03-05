<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao');            // Chave estrangeira para usuários (gerentes)
            $table->string('equipe');
            $table->foreignId('manager_id')
                ->constrained('users')
                ->onDelete('cascade'); // se o gerente for deletado, o projeto também

            $table->timestamps();
        });
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 55); // sem acento
            $table->text('descricao');     // text() para textos maiores
            $table->date('prazo');
            $table->enum('prioridade', ['alta', 'media', 'baixa']);
            $table->enum('status', ['a_fazer', 'em_andamento', 'concluida'])->default('a_fazer');

            // FK para projeto
            $table->foreignId('projeto_id')
                ->constrained('projetos')
                ->onDelete('restrict');

            // FK para responsável
            $table->foreignId('responsible_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
        Schema::create('subtarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 55);       // mesmo padrão da tarefa
            $table->text('descricao');          // text() para textos maiores
            $table->date('prazo');
            $table->enum('prioridade', ['alta', 'media', 'baixa']);
            $table->enum('status', ['a_fazer', 'em_andamento', 'concluida'])->default('a_fazer');

            // FK para a tarefa principal
            $table->foreignId('tarefa_id')
                ->constrained('tarefas')      // aponta para a tabela tarefas
                ->onDelete('restrict');
            // FK para responsável
            $table->foreignId('responsible_id')
                ->constrained('users')       // aponta para usuários
                ->onDelete('cascade');

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('subtarefas');
        Schema::dropIfExists('tarefas');
        Schema::dropIfExists('projetos');
    }
};
