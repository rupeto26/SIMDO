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
        Schema::create('generated_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_version_id')->constrained('template_versions')->restrictOnDelete();
            $table->string('nomor_dokumen')->nullable();
            $table->string('file_docx');
            $table->string('file_pdf')->nullable();
            $table->string('hash_docx', 64)->nullable();
            $table->string('hash_pdf', 64)->nullable();
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->text('failure_reason')->nullable();
            $table->foreignId('generated_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();

            $table->index('nomor_dokumen');
            $table->index('generated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generated_documents');
    }
};
