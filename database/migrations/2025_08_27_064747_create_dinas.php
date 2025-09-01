<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dinas', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id', 50); // Sesuaikan dengan panjang maksimal dari employee_id di tabel employees
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->text('tujuan_dinas')->nullable();
            $table->timestamp('tanggal_berangkat')->nullable();
            $table->timestamp('tanggal_pulang')->nullable();
            $table->text('deskripsi_dinas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dinas');
    }
};
