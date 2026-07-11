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
        Schema::table('master_kantah', function (Blueprint $table) {
            // kanwil_id stays as the administrative "which regional office"
            // relationship (used by the Master Kantah CRUD screens);
            // kabupaten_id is the 1-Kantah-per-Kabupaten/Kota relationship
            // the Generate Dokumen form's cascade dropdown needs to
            // auto-select the right Kantah once a Kabupaten is chosen.
            $table->foreignId('kabupaten_id')->nullable()->after('kanwil_id')->constrained('master_kabupaten')->cascadeOnDelete();
            $table->unique('kabupaten_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_kantah', function (Blueprint $table) {
            $table->dropUnique(['kabupaten_id']);
            $table->dropConstrainedForeignId('kabupaten_id');
        });
    }
};
