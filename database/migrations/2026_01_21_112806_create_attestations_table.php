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
        Schema::create('attestations', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->string('payroll_id');
            $table->string('designation');
            $table->string('work_location');
            $table->string('email');
            $table->string('phone_no');
            $table->text('address')->nullable();
            $table->text('employee_signature');
            $table->date('employee_signed_date');
            $table->foreignId('department_id')->constrained();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('attestation_file')->nullable();
            $table->longText('attestation_content')->nullable();
            $table->integer('year')->default(2024);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attestations');
    }
};
