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
        Schema::create('template_placeholders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_version_id')->constrained('template_versions')->cascadeOnDelete();
            $table->string('nama');
            $table->string('label');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', [
                'text', 'textarea', 'number', 'date', 'dropdown', 'repeatable', 'formula', 'image',
            ]);
            $table->string('datasource')->nullable();
            $table->boolean('required')->default(false);
            $table->boolean('repeatable')->default(false);
            $table->string('default_value')->nullable();
            $table->json('validation_rule')->nullable();
            $table->json('condition')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['template_version_id', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_placeholders');
    }
};
