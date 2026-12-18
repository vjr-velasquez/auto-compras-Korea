<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('marca')->nullable()->index();
            $table->string('modelo')->nullable();
            $table->string('serie')->nullable();
            $table->softDeletes();
        });

        Schema::create('producto_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->string('ruta');
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_fotos');

        Schema::table('productos', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['marca']);
            $table->dropColumn(['marca', 'modelo', 'serie']);
        });
    }
};
