<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
            $table->foreign('position_id')->references('id')->on('positions')->nullOnDelete();
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('manager_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('positions', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('payslips', function (Blueprint $table) {
            $table->foreign('payroll_id')->references('id')->on('payrolls')->cascadeOnDelete();
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('salary_components', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('leave_balances', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id', 'position_id']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
        });

        Schema::table('positions', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropForeign(['employee_id', 'leave_type_id', 'approved_by']);
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropForeign(['employee_id', 'approved_by']);
        });

        Schema::table('payslips', function (Blueprint $table) {
            $table->dropForeign(['payroll_id', 'employee_id']);
        });

        Schema::table('salary_components', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('leave_balances', function (Blueprint $table) {
            $table->dropForeign(['employee_id', 'leave_type_id']);
        });
    }
};
