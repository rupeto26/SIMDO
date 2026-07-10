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
        Schema::create('template_formulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placeholder_id')->constrained('template_placeholders')->cascadeOnDelete();
            $table->string('formula');
            $table->json('parameter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_formulas');
    }
};
