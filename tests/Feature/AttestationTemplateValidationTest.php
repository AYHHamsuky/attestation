<?php

use App\Models\AttestationTemplate;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('prevents creating duplicate template for same department and year', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $department = Department::factory()->create();
    $year = (int) date('Y');

    AttestationTemplate::create([
        'department_id' => $department->id,
        'year' => $year,
        'hazards_risks' => [['nature' => 'Existing hazard']],
        'attestation_statement' => 'Existing template statement.',
        'uploaded_by' => $admin->id,
    ]);

    $response = $this->actingAs($admin)
        ->from(route('admin.attestation-templates.create'))
        ->post(route('admin.attestation-templates.store'), [
            'department_id' => $department->id,
            'year' => $year,
            'hazards_risks' => json_encode([['nature' => 'New hazard']]),
            'attestation_statement' => 'New template statement.',
        ]);

    $response->assertRedirect(route('admin.attestation-templates.create'));
    $response->assertSessionHasErrors('year');
});

it('allows updating existing template without triggering duplicate validation', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $department = Department::factory()->create();
    $year = (int) date('Y');

    $template = AttestationTemplate::create([
        'department_id' => $department->id,
        'year' => $year,
        'hazards_risks' => [['nature' => 'Existing hazard']],
        'attestation_statement' => 'Existing template statement.',
        'uploaded_by' => $admin->id,
    ]);

    $response = $this->actingAs($admin)
        ->put(route('admin.attestation-templates.update', $template), [
            'department_id' => $department->id,
            'year' => $year,
            'hazards_risks' => json_encode([['nature' => 'Updated hazard']]),
            'attestation_statement' => 'Updated template statement.',
        ]);

    $response->assertRedirect(route('admin.attestation-templates.index'));
    $response->assertSessionHasNoErrors();
});
