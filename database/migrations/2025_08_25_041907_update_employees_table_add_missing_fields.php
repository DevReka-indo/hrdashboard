<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hanya tambahkan jika belum ada
            if (!Schema::hasColumn('employees', 'nik')) {
                $table->string('nik')->nullable()->after('email');
            }

            if (!Schema::hasColumn('employees', 'mobile_phone')) {
                $table->string('mobile_phone')->nullable()->after('email');
            }

            if (!Schema::hasColumn('employees', 'gender')) {
                $table->string('gender')->nullable();
            }

            if (!Schema::hasColumn('employees', 'employment_type')) {
                $table->string('employment_type')->nullable();
            }

            if (!Schema::hasColumn('employees', 'branch')) {
                $table->string('branch')->nullable();
            }

            if (Schema::hasColumn('employees', 'avatar')) {
                $table->string('avatar')->nullable()->change(); // pastikan bisa null
            }
        });

        // Rename columns (hanya jika kolom lama masih ada)
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'employee_status') && !Schema::hasColumn('employees', 'work_status')) {
                $table->renameColumn('employee_status', 'work_status');
            }

            if (Schema::hasColumn('employees', 'organization_name') && !Schema::hasColumn('employees', 'department')) {
                $table->renameColumn('organization_name', 'department');
            }

            if (Schema::hasColumn('employees', 'job_position') && !Schema::hasColumn('employees', 'position')) {
                $table->renameColumn('job_position', 'position');
            }
        });

        // Tambahkan index (hindari duplikat)
        Schema::table('employees', function (Blueprint $table) {
            $columns = ['employee_id', 'work_status', 'department', 'position'];
            foreach ($columns as $column) {
                if (!Schema::hasIndex('employees', "employees_{$column}_index")) {
                    $table->index($column);
                }
            }
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hapus index dulu
            $table->dropIndex(['employee_id']);
            $table->dropIndex(['work_status']);
            $table->dropIndex(['department']);
            $table->dropIndex(['position']);

            // Hapus kolom jika ada
            if (Schema::hasColumn('employees', 'nik')) {
                $table->dropColumn('nik');
            }
            if (Schema::hasColumn('employees', 'mobile_phone')) {
                $table->dropColumn('mobile_phone');
            }
            if (Schema::hasColumn('employees', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('employees', 'employment_type')) {
                $table->dropColumn('employment_type');
            }
            if (Schema::hasColumn('employees', 'branch')) {
                $table->dropColumn('branch');
            }

            // Balikkan rename jika kolom tujuan ada
            if (Schema::hasColumn('employees', 'work_status')) {
                $table->renameColumn('work_status', 'employee_status');
            }
            if (Schema::hasColumn('employees', 'department')) {
                $table->renameColumn('department', 'organization_name');
            }
            if (Schema::hasColumn('employees', 'position')) {
                $table->renameColumn('position', 'job_position');
            }
        });
    }
};
