<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('ingresos_inventario', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vino_id')->constrained('vinos')->onDelete('cascade');
        $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
        $table->integer('cantidad');
        $table->date('fecha_ingreso');
        $table->decimal('costo_unitario', 10, 2)->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingreso_inventarios');
    }
};
