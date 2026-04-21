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
        Schema::table('attestations', function (Blueprint $table) {
            $table->index('status');
            $table->index('year');
            $table->index('submission_type');
            $table->index(['department_id', 'status']);
            $table->index(['department_id', 'submission_type', 'status'], 'attestations_dept_type_status_index');
            $table->index('created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index(['role', 'department_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['year']);
            $table->dropIndex(['submission_type']);
            $table->dropIndex(['department_id', 'status']);
            $table->dropIndex('attestations_dept_type_status_index');
            $table->dropIndex(['created_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['role', 'department_id']);
        });
    }
};
