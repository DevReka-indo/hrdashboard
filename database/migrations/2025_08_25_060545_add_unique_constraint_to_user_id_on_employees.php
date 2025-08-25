<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hanya tambahkan unique jika belum ada
            if (Schema::hasColumn('employees', 'user_id')) {
                $table->unique('user_id');
            }

            Schema::table('employees', function (Blueprint $table) {
                $table->string('position')->default('Not Assigned')->change();
                $table->string('employment_status')->default('Unknown')->change();
                $table->string('work_status')->default('Active')->change();
                $table->string('department')->default('General')->change();
            });

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hanya hapus unique jika index-nya ada
            try {
                $table->dropUnique('user_id');
            } catch (\Exception $e) {
                // Abaikan jika index tidak ditemukan
                // Bisa juga cek manual via INFORMATION_SCHEMA
            }
        });
    }
};
