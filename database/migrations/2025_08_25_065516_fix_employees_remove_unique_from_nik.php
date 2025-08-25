<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hapus unique index dari nik
            $table->dropUnique(['nik']);
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unique('nik');
        });
    }
};
