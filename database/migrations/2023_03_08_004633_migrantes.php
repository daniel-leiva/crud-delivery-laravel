<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('migrantes', function(Blueprint $table){
            $table->bigIncrements('id');
            $table->bigInteger('numero');
            $table->string('nombre_completo');
            $table->integer('npi');
            $table->integer('nucleo');
            $table->integer('nna_edad');
            $table->integer('mayor_edad');
            $table->string('genero');
            $table->string('nacionalidad');
            $table->string('tipologia');
            $table->longText('plan_movilidad');
            $table->date('fecha_ingreso');
            $table->date('fecha_salida');
            $table->integer('locker');
            $table->integer('bodega');
            $table->longText('observaciones');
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
        //
    }
};
