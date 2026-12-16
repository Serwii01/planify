<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->foreignId('rol_id')->nullable()
                ->constrained('roles')->nullOnDelete();

            $table->foreignId('ciudad_id')->nullable()
                ->constrained('ciudades')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rol_id');
            $table->dropConstrainedForeignId('ciudad_id');
        });
    }
};
