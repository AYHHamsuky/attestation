<?php

use App\Mail\AttestationSubmittedConfirmation;
use App\Mail\AttestationSubmittedToHOD;
use App\Models\Attestation;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('stores employee submission with backward-compatible fields and sends notifications', function () {
    Mail::fake();

    $department = Department::factory()->create([
        'name' => 'Engineering',
        'slug' => 'engineering',
    ]);

    $hod = User::factory()->create([
        'role' => 'hod',
        'department_id' => $department->id,
        'email' => 'hod@example.com',
        'email_verified_at' => now(),
    ]);

    $employee = User::factory()->create([
        'role' => 'employee',
        'department_id' => $department->id,
        'email' => 'employee@example.com',
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($employee)->post(route('attestations.store', ['department' => $department->slug]), [
        'full_name' => 'Jane Ada Doe',
        'payroll_id' => 'PAY12345',
        'phone_no' => '08012345678',
        'accept_attestation' => '1',
        'employee_signature' => 'Jane Ada Doe',
        'employee_signed_date' => now()->toDateString(),
    ]);

    $response->assertRedirect(route('attestations.success'));

    $attestation = Attestation::first();
    expect($attestation)->not()->toBeNull();
    expect($attestation->full_name)->toBe('Jane Ada Doe');
    expect($attestation->first_name)->toBe('Jane');
    expect($attestation->last_name)->toBe('Ada Doe');
    expect($attestation->email)->toBe('employee@example.com');

    Mail::assertQueued(AttestationSubmittedConfirmation::class, function ($mail) use ($employee) {
        return $mail->hasTo($employee->email);
    });

    Mail::assertQueued(AttestationSubmittedToHOD::class, function ($mail) use ($hod) {
        return $mail->hasTo($hod->email);
    });
});
