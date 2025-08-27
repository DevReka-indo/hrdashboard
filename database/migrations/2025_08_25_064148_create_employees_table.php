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
        Schema::create('employees', function (Blueprint $table) {
            // Gunakan user_id sebagai primary key (dari Talenta)
            $table->string('user_id')->primary(); // ID unik dari Talenta

            // Informasi dasar
            $table->string('employee_id')->unique(); // Nomor pegawai (bisa jadi unique)
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('nik')->nullable()->nullable(); // KTP
            $table->string('mobile_phone')->nullable();
            $table->string('gender')->nullable();

            // Pekerjaan
            $table->string('position')->nullable();
            $table->string('department')->nullable(); // organization_name
            $table->string('employment_status')->nullable(); // Permanent, Contract
            $table->string('work_status')->nullable(); // Active, Resigned
            $table->string('branch')->nullable(); // cabang perusahaan
            $table->date('join_date')->nullable();

            // Avatar
            $table->text('avatar')->nullable();

            // Timestamps
            $table->timestamps();
        });

        // Tambahkan index untuk performa pencarian
        Schema::table('employees', function (Blueprint $table) {
            $table->index('employee_id');
            $table->index('department');
            $table->index('position');
            $table->index('work_status');
            $table->index('join_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
