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
        Schema::table('template_placeholders', function (Blueprint $table) {
            $table->string('cascade_parent')->nullable()->after('repeat_group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('template_placeholders', function (Blueprint $table) {
            $table->dropColumn('cascade_parent');
        });
    }
};
