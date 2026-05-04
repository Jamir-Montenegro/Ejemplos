<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations: CREA la tabla
     * Método up() 
     */
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id(); // Primary Key autoincremental (BIGINT)
            $table->string('nombre', 150); // VARCHAR(150) NOT NULL
            $table->text('descripcion')->nullable(); // TEXT, permite NULL
            $table->date('fecha'); // DATE
            $table->time('hora')->nullable(); // TIME, opcional
            $table->string('lugar', 100)->nullable(); // VARCHAR(100)
            $table->decimal('precio', 8, 2)->default(0.00); // DECIMAL(8,2)
            $table->integer('cupos')->default(100); // INT
            $table->timestamps(); // created_at + updated_at (automáticos)
        });
    }

    /**
     * Reverse the migrations: ELIMINA la tabla
     * Método down() 
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};