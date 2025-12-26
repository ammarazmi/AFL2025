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
        Schema::create('tbl_kerusakanperalatans', function (Blueprint $table) {
            $table->uuid('id')->primary(); //pk guid
            // FK ke tbl_gambars.id (UUID)
            $table->foreignUuid('gambar_id')
                ->nullable()
                ->constrained('tbl_gambars')
                ->nullOnDelete();
            $table->string('nama_peralatan');
            $table->string('scenario_kerusakan');
            $table->string('status_keruskaan');
            $table->string('lokasi_peralatan');
            $table->string('scenario_perbaikan');
            $table->string('status_perbaikan');
            $table->string('nama_pengguna');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_kerusakanperalatans');
    }
};
