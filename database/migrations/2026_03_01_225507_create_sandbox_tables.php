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
        // Conexión Sandbox simulada (aislada del core aplicativo)
        Schema::connection('sandbox')->create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ubicacion');
            $table->timestamps();
        });

        Schema::connection('sandbox')->create('empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->string('nombre');
            $table->string('puesto');
            $table->decimal('salario', 10, 2);
            $table->date('fecha_contratacion');
            $table->timestamps();
        });

        Schema::connection('sandbox')->create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('empresa');
            $table->string('correo');
            $table->timestamps();
        });

        Schema::connection('sandbox')->create('ordenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->date('fecha');
            $table->decimal('total', 10, 2);
            $table->string('estado'); // completada, pendiente, cancelada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('sandbox')->dropIfExists('ordenes');
        Schema::connection('sandbox')->dropIfExists('clientes');
        Schema::connection('sandbox')->dropIfExists('empleados');
        Schema::connection('sandbox')->dropIfExists('departamentos');
    }
};
