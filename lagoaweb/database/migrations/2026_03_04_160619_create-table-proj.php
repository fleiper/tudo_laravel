<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table){
            $table->id();
            $table->string('nome');
            $table->string('descricao');
            $table->string('equipe');
            $table->foreignId('manager_id')->constrained('users')->onDelete('cascade');
        });
        Schema::create("tarefas", function (Blueprint $table){
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->date('prazo');
            $table->enum('prioridade', ['baixa', 'media', 'alta']);
            $table->enum('status', ['a_fazer', 'em_andamento', 'concluida']);

            $table->foreignId('projeto_id')->constrained('projetos')->onDelete('cascade');
            $table->foreignId('responsible_id')->constrained('users')->onDelete('cascade');
        });
        Schema::create('subtarefas', function(Blueprint $table){
        $table->id();
        $table->string('titulo', 55);
        $table->text('descricao');
        $table->date('prazo');
        $table->enum('prioridade', ['baixa', 'media', 'alta']);
        $table->enum('status', ['a_fazer', 'em_andamento','concluida']);

        $table->foreignId('tarefa_id')->constrained('tarefas')->onDelete('cascade');
        $table->foreignId('responsible_id')->constrained('users')->onDelete('cascade');
    
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('subtarefas');
        Schema::dropIfExists('tarefas');
        Schema::dropIfExists("projetos");
    }
};
