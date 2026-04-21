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
        Schema::table('attestation_templates', function (Blueprint $table) {
            $table->text('mandatory_note')->nullable()->after('attestation_statement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attestation_templates', function (Blueprint $table) {
            $table->dropColumn('mandatory_note');
        });
    }
};
