<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('perfil', 15)->default('cliente');
            $table->foreignId('cliente_id')->nullable()->unique()->constrained('clientes')->cascadeOnDelete();
        });
        // As contas da versão anterior eram exclusivamente de funcionários.
        DB::table('users')->update(['perfil' => 'admin']);
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cliente_id']);
            $table->dropUnique(['cliente_id']);
            $table->dropColumn(['perfil', 'cliente_id']);
        });
    }
};
