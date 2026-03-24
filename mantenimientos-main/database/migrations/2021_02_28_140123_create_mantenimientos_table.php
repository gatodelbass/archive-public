<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMantenimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_mantenimiento');
            $table->string('codigo_equipo');            
            $table->string('nombre_equipo');
            $table->longText('observacion');
            $table->string('estado_mantenimiento')->default("No Ejecutado");
            $table->string('tipo_mantenimiento')->default("Preventivo");
            $table->string('tipo_trabajo')->default("Interno");
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mantenimientos');
    }
}
