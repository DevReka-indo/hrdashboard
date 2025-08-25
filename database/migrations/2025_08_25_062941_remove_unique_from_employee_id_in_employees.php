<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hapus unique index dari employee_id
            $table->dropUnique(['employee_id']);
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unique('employee_id');
        });
    }
};
