<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('descricao');
            // Chave estrangeira para usuários (gerentes)
            $table->foreignId('manager_id')
                ->constrained('users')
                ->onDelete('cascade'); // se o gerente for deletado, o projeto também

            $table->timestamps();
        });
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 55); // sem acento
            $table->text('descricao');     // text() para textos maiores
            $table->date('prazo');

            $table->enum('prioridade', ['alta', 'media', 'baixa']);
            $table->enum('status', ['a_fazer', 'em_andamento', 'concluida'])->default('a_fazer');

            // FK para projeto
            $table->foreignId('project_id')
                ->constrained('projects')
                ->onDelete('cascade');

            // FK para responsável
            $table->foreignId('responsible_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
        Schema::create('subtasks', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 55);       // mesmo padrão da tarefa
            $table->text('descricao');          // text() para textos maiores
            $table->date('prazo');
            $table->enum('prioridade', ['alta', 'media', 'baixa']);
            $table->enum('status', ['a_fazer', 'em_andamento', 'concluida'])->default('a_fazer');

            // FK para a tarefa principal
            $table->foreignId('task_id')
                ->constrained('tasks')      // aponta para a tabela tasks
                ->onDelete('cascade');

            // FK para responsável
            $table->foreignId('responsible_id')
                ->constrained('users')       // aponta para usuários
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Desfaz as criações na ordem inversa para respeitar constraints
        Schema::dropIfExists('subtasks');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('projects');
    }
};
