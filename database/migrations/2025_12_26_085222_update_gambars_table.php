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
        Schema::table('tbl_gambars', function (Blueprint $table) {
            $table->string('path')->after('nama_gambar'); // bisa nullable kalau data lama sudah ada
            // $table->string('path')->nullable()->after('nama_gambar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_gambars', function (Blueprint $table) {
            $table->dropColumn('path');
        });
    }
};
