<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Esquema del almacén institucional de bienes de uso y consumo.
 * Inventario perpetuo valuado a costo promedio ponderado (kardex por artículo).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Unidades organizativas que solicitan materiales
        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 160);
            $table->foreignId('jefe_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('unidad_id')->nullable()->after('department')->constrained('unidades')->nullOnDelete();
        });

        // Objetos específicos de gasto (clasificador presupuestario, rubro 541)
        Schema::create('especificos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 160);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 160);
            $table->string('nit', 20)->nullable();
            $table->string('nrc', 20)->nullable();
            $table->string('contacto', 120)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('correo', 120)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->foreignId('especifico_id')->constrained('especificos');
            $table->string('unidad_medida', 30);
            $table->string('ubicacion', 60)->nullable();
            $table->decimal('stock_minimo', 12, 2)->default(0);
            $table->decimal('stock_maximo', 12, 2)->default(0);
            $table->decimal('existencia', 12, 2)->default(0);
            $table->decimal('costo_promedio', 14, 4)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->index(['especifico_id', 'activo']);
        });

        // Ingresos al almacén (compras, donaciones, devoluciones, inventario inicial)
        Schema::create('ingresos', function (Blueprint $table) {
            $table->id();
            $table->string('correlativo', 20)->unique();
            $table->date('fecha');
            $table->string('tipo', 20); // compra, donacion, devolucion, transferencia, inicial
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores');
            $table->string('orden_compra', 40)->nullable();
            $table->string('factura', 40)->nullable();
            $table->string('acta_recepcion', 40)->nullable();
            $table->text('observaciones')->nullable();
            $table->decimal('total', 14, 2)->default(0);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('ingreso_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingreso_id')->constrained('ingresos')->cascadeOnDelete();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 12, 2);
            $table->decimal('costo_unitario', 14, 4);
            $table->decimal('subtotal', 14, 2);
        });

        // Requisiciones de las unidades: enviada → aprobada/rechazada → despachada
        Schema::create('requisiciones', function (Blueprint $table) {
            $table->id();
            $table->string('correlativo', 20)->unique();
            $table->date('fecha');
            $table->foreignId('unidad_id')->constrained('unidades');
            $table->foreignId('solicitante_id')->constrained('users');
            $table->text('justificacion');
            $table->string('estado', 20)->default('enviada')->index();
            $table->foreignId('aprobado_por')->nullable()->constrained('users');
            $table->timestamp('aprobado_at')->nullable();
            $table->text('motivo_rechazo')->nullable();
            $table->foreignId('despachado_por')->nullable()->constrained('users');
            $table->timestamp('despachado_at')->nullable();
            $table->string('recibido_por', 120)->nullable();
            $table->decimal('total', 14, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('requisicion_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisicion_id')->constrained('requisiciones')->cascadeOnDelete();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad_solicitada', 12, 2);
            $table->decimal('cantidad_aprobada', 12, 2)->nullable();
            $table->decimal('cantidad_despachada', 12, 2)->nullable();
            $table->decimal('costo_unitario', 14, 4)->nullable();
            $table->decimal('subtotal', 14, 2)->nullable();
        });

        // Ajustes de inventario (toma física, merma, vencimiento, daño)
        Schema::create('ajustes', function (Blueprint $table) {
            $table->id();
            $table->string('correlativo', 20)->unique();
            $table->date('fecha');
            $table->string('motivo', 30);
            $table->text('observaciones');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('ajuste_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ajuste_id')->constrained('ajustes')->cascadeOnDelete();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('existencia_sistema', 12, 2);
            $table->decimal('existencia_fisica', 12, 2);
            $table->decimal('diferencia', 12, 2);
            $table->decimal('costo_unitario', 14, 4);
        });

        // Kardex: cada entrada o salida deja el saldo resultante
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->date('fecha');
            $table->string('tipo', 10); // entrada, salida
            $table->string('origen', 20); // ingreso, requisicion, ajuste
            $table->string('documento', 20);
            $table->nullableMorphs('referencia');
            $table->foreignId('unidad_id')->nullable()->constrained('unidades');
            $table->decimal('cantidad', 12, 2);
            $table->decimal('costo_unitario', 14, 4);
            $table->decimal('total', 14, 2);
            $table->decimal('saldo_cantidad', 12, 2);
            $table->decimal('saldo_costo', 14, 4);
            $table->decimal('saldo_valor', 14, 2);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
            $table->index(['articulo_id', 'id']);
            $table->index(['fecha', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
        Schema::dropIfExists('ajuste_detalles');
        Schema::dropIfExists('ajustes');
        Schema::dropIfExists('requisicion_detalles');
        Schema::dropIfExists('requisiciones');
        Schema::dropIfExists('ingreso_detalles');
        Schema::dropIfExists('ingresos');
        Schema::dropIfExists('articulos');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('especificos');
        Schema::table('users', fn (Blueprint $t) => $t->dropConstrainedForeignId('unidad_id'));
        Schema::dropIfExists('unidades');
    }
};
