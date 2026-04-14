<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id(); // A prova pede: "ID gerado pelo SGBD"
            $table->string('nome');
            $table->text('descricao');
            // A prova pede: "status obrigatoriamente e automaticamente definido como Disponível"
            $table->string('status')->default('Disponível'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};