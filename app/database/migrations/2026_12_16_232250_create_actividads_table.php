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
    Schema::create('actividades', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->text('descripcion');
        $table->dateTime('fecha_hora_inicio');
        $table->string('ubicacion');
        $table->decimal('latitud', 10, 7);
        $table->decimal('longitud', 10, 7);
        $table->unsignedInteger('aforo');
        $table->boolean('predeterminada')->default(false);
        $table->foreignId('tipo_actividad_id')->constrained('tipos_actividad');
        $table->foreignId('creado_por_id')->nullable()->constrained('usuarios')->nullOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('actividades');
}
};
