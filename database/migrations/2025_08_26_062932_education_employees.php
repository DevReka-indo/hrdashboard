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
        Schema::table('employees', function (Blueprint $table) {
            $educationColumns = ['education_degree', 'institution_name', 'majors'];
            $table->string('education_degree')->nullable();
            $table->string('institution_name')->nullable();
            $table->string('majors')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['education_degree', 'institution_name', 'majors']);
        });
    }
};
