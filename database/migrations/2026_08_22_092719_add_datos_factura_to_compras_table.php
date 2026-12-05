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
        Schema::table('compras', function (Blueprint $table) {
            // Agregamos fecha_compra y nro_comprobante (permitimos nulos por las compras viejas)
            $table->date('fecha_compra')->nullable()->after('metodo_pago');
            $table->string('nro_comprobante')->nullable()->after('fecha_compra');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('compras', function (Blueprint $table) {
            // Si hacemos rollback, eliminamos las columnas
            $table->dropColumn(['fecha_compra', 'nro_comprobante']);
        });
    }
};
