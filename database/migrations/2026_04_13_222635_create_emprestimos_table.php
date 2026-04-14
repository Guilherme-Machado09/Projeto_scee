<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();
            // Aqui fazemos a ligação com a tabela de equipamentos (Chave Estrangeira)
            $table->foreignId('equipamento_id')->constrained('equipamentos')->onDelete('cascade');
            
            $table->string('nome_requerente'); // A prova pede o "Nome do Requerente"
            $table->timestamp('data_emprestimo')->useCurrent(); // Salva a data exata do clique
            $table->timestamp('data_devolucao')->nullable(); // Fica vazio até a pessoa devolver
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};