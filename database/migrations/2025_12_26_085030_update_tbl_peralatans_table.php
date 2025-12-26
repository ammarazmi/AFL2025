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
        Schema::table('tbl_peralatans', function (Blueprint $table) {
            $table->string('nama_peralatan')->after('id');
            $table->string('jenis_peralatan')->after('nama_peralatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_peralatans', function (Blueprint $table) {
             $table->dropColumn(['nama_peralatan', 'jenis_peralatan']);
        });
    }
};
