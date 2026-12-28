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
        //
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ejemplo: Restaurantes, Museos, Parques, etc.
            $table->string('icono')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
        Schema::create('categoria_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('sitios_turisticos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuario que agregó el sitio
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade'); // Categoría principal del sitio
            $table->string('nombre');
            $table->text('descripcion');
            $table->string('direccion');
            // Coordenadas para Leaflet/Google Maps
            $table->decimal('latitud', 10, 8);
            $table->decimal('longitud', 11, 8);
            $table->boolean('aprobado')->default(false); // Para moderación de sitios
            $table->timestamps();
        });

        Schema::create('categoria_sitio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitio_id')->constrained('sitios_turisticos')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('sitio_id')->constrained('sitios_turisticos')->onDelete('cascade');
            $table->dateTime('fecha_visita');
            $table->string('foto')->nullable(); // Ruta o URL de la foto
            $table->integer('calificacion')->nullable(); // Ejemplo: 1 a 5 estrellas
            $table->text('comentario')->nullable();
            $table->timestamps();
        });
        // Tabla de Logros
        Schema::create('logros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ejemplo: "Explorador Gastronómico"
            $table->text('descripcion');
            $table->smallInteger('xp');
            $table->smallInteger('monedas');
            $table->integer('objetivo_visitas'); 
            $table->timestamps();
        });

        // Tabla de Recompensas (Premios por obtener un logro)
        Schema::create('recompensas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logro_id')->constrained('logros')->onDelete('cascade');
            $table->string('premio'); // Ejemplo: "Cupón 20% descuento" o "Medalla de Oro"
            $table->string('codigo_canje')->nullable();
            $table->timestamps();
        });

        // Relación Logros obtenidos por Usuarios
        Schema::create('logro_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('logro_id')->constrained('logros')->onDelete('cascade');
            $table->timestamp('fecha_obtencion')->useCurrent();
            $table->timestamps();
        });
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitio_id')->constrained('sitios_turisticos')->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->integer('visitas')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
