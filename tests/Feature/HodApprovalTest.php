<?php

use App\Models\Attestation;
use App\Models\Department;
use App\Models\User;

beforeEach(function () {
    // Create a department for testing
    $this->department = Department::factory()->create([
        'name' => 'Test Engineering',
        'slug' => 'test-engineering',
    ]);

    // Create HOD user
    $this->hod = User::factory()->create([
        'name' => 'Test HOD',
        'email' => 'hod@test.com',
        'role' => 'hod',
        'department_id' => $this->department->id,
    ]);

    // Create employee user
    $this->employee = User::factory()->create([
        'name' => 'Test Employee',
        'email' => 'employee@test.com',
        'role' => 'employee',
        'department_id' => $this->department->id,
    ]);

    // Create a pending attestation
    $this->attestation = Attestation::factory()->create([
        'first_name' => 'Test',
        'last_name' => 'Employee',
        'payroll_id' => 'PAY001',
        'designation' => 'Engineer',
        'work_location' => 'Head Office',
        'email' => 'test@example.com',
        'phone_no' => '08012345678',
        'employee_signature' => 'Test Employee',
        'employee_signed_date' => now()->subDay(),
        'department_id' => $this->department->id,
        'status' => 'pending',
        'year' => now()->year,
    ]);
});

it('hod can view approvals index', function () {
    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.index'));

    $response->assertSuccessful();
    $response->assertViewHas('attestations');
    $response->assertSee('Test Employee');
});

it('hod can view their department attestations only', function () {
    $otherDept = Department::factory()->create([
        'name' => 'Other Department',
        'slug' => 'other-department',
    ]);

    $otherAttestation = Attestation::factory()->create([
        'first_name' => 'Other',
        'last_name' => 'Employee',
        'department_id' => $otherDept->id,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.index'));

    $response->assertSuccessful();
    $response->assertSee('Test Employee');
    $response->assertDontSee('Other Employee');
});

it('hod can view attestation detail', function () {
    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.show', $this->attestation));

    $response->assertSuccessful();
    $response->assertSee('Test Employee');
    $response->assertSee('Review Attestation');
});

it('hod cannot view attestation from other department', function () {
    $otherDept = Department::factory()->create([
        'name' => 'Other Department',
        'slug' => 'other-department',
    ]);

    $otherAttestation = Attestation::factory()->create([
        'department_id' => $otherDept->id,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.show', $otherAttestation));

    $response->assertForbidden();
});

it('hod can filter attestations by status', function () {
    Attestation::factory()->create([
        'first_name' => 'Approved',
        'last_name' => 'Employee',
        'department_id' => $this->department->id,
        'status' => 'approved',
    ]);

    Attestation::factory()->create([
        'first_name' => 'Rejected',
        'last_name' => 'Employee',
        'department_id' => $this->department->id,
        'status' => 'rejected',
    ]);

    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.index', ['status' => 'approved']));

    $response->assertSuccessful();
    $response->assertSee('Approved Employee');
    $response->assertDontSee('Rejected Employee');
    $response->assertDontSee('Test Employee');
});

it('hod edit route redirects to review page', function () {
    $response = $this->actingAs($this->hod)
        ->get(route('hod.approvals.edit', $this->attestation));

    $response->assertRedirect(route('hod.approvals.show', $this->attestation));
});

it('hod can approve attestation', function () {
    $response = $this->actingAs($this->hod)
        ->post(route('hod.approvals.approve', $this->attestation));

    $response->assertRedirect(route('hod.approvals.index'));

    $this->attestation->refresh();
    expect($this->attestation->status)->toBe('approved');
});

it('hod can reject attestation with reason', function () {
    $response = $this->actingAs($this->hod)
        ->post(route('hod.approvals.reject', $this->attestation), [
            'rejection_reason' => 'Missing required information',
        ]);

    $response->assertRedirect(route('hod.approvals.index'));

    $this->attestation->refresh();
    expect($this->attestation->status)->toBe('rejected');
    expect($this->attestation->rejection_reason)->toBe('Missing required information');
});

it('hod must provide rejection reason', function () {
    $response = $this->actingAs($this->hod)
        ->post(route('hod.approvals.reject', $this->attestation), [
            'rejection_reason' => '',
        ]);

    $response->assertSessionHasErrors('rejection_reason');
});

it('employee cannot access hod routes', function () {
    $response = $this->actingAs($this->employee)
        ->get(route('hod.approvals.index'));

    $response->assertForbidden();
});

it('unauthenticated user cannot access hod routes', function () {
    $response = $this->get(route('hod.approvals.index'));

    $response->assertRedirect(route('login'));
});
