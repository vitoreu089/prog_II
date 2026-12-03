<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('solicitacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('assunto', 100);
            $table->text('descricao');
            $table->string('status', 20)->default('Pendente');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('solicitacoes'); }
};
