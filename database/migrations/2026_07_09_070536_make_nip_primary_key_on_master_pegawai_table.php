<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_pegawai', function (Blueprint $table) {
            $table->dropUnique(['nip']);
        });

        Schema::table('master_pegawai', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        DB::statement('ALTER TABLE master_pegawai ADD PRIMARY KEY (nip)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE master_pegawai DROP PRIMARY KEY');

        Schema::table('master_pegawai', function (Blueprint $table) {
            $table->id()->first();
        });

        Schema::table('master_pegawai', function (Blueprint $table) {
            $table->unique('nip');
        });
    }
};
