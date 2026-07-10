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
        Schema::create('master_kantah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kanwil_id')->constrained('master_kanwil')->cascadeOnDelete();
            $table->string('kode', 20);
            $table->string('nama');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['kanwil_id', 'kode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_kantah');
    }
};
