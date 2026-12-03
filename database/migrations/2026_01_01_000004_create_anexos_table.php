<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('anexos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitacao_id')->constrained('solicitacoes')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('autor', 100);
            $table->string('perfil', 10);
            $table->string('nome', 200);
            $table->string('caminho');
            $table->string('mime', 50);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('anexos'); }
};
