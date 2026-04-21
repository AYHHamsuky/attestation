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
            // Add full_name column
            $table->string('full_name')->nullable()->after('id');

            // Make old personal fields nullable (for backward compatibility)
            $table->string('first_name')->nullable()->change();
            $table->string('last_name')->nullable()->change();
            $table->string('designation')->nullable()->change();
            $table->string('work_location')->nullable()->change();
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->dropColumn('full_name');

            // Restore old fields as required
            $table->string('first_name')->nullable(false)->change();
            $table->string('last_name')->nullable(false)->change();
            $table->string('designation')->nullable(false)->change();
            $table->string('work_location')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};
