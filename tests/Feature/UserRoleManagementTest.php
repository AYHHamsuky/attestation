<?php

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('superadmin can view user management index', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    $employees = User::factory()->count(5)->create(['role' => 'employee', 'email_verified_at' => now()]);

    $this->actingAs($superadmin)
        ->get(route('admin.users.index'))
        ->assertSuccessful()
        ->assertViewIs('admin.users.index')
        ->assertViewHas('users');
});

it('superadmin can see paginated user list', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    User::factory()->count(25)->create(['role' => 'employee', 'email_verified_at' => now()]);

    $response = $this->actingAs($superadmin)->get(route('admin.users.index'));

    $response->assertSuccessful();
    expect($response->viewData('users')->count())->toBe(20); // Pagination limit
});

it('superadmin can view edit user form', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    $employee = User::factory()->create(['role' => 'employee', 'email_verified_at' => now()]);

    $this->actingAs($superadmin)
        ->get(route('admin.users.edit', $employee))
        ->assertSuccessful()
        ->assertViewIs('admin.users.edit')
        ->assertViewHas('user', $employee);
});

it('superadmin can update user role', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    $employee = User::factory()->create(['role' => 'employee', 'email_verified_at' => now()]);
    $department = Department::factory()->create();

    $this->actingAs($superadmin)
        ->put(route('admin.users.update', $employee), [
            'role' => 'admin',
            'department_id' => $department->id,
        ])
        ->assertRedirectToRoute('admin.users.index')
        ->assertSessionHas('success');

    expect($employee->fresh()->role)->toBe('admin');
    expect($employee->fresh()->department_id)->toBe($department->id);
});

it('superadmin can delete a user', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    $employee = User::factory()->create(['role' => 'employee', 'email_verified_at' => now()]);

    $this->actingAs($superadmin)
        ->delete(route('admin.users.destroy', $employee))
        ->assertRedirectToRoute('admin.users.index')
        ->assertSessionHas('success');

    expect(User::find($employee->id))->toBeNull();
});

it('employee cannot access user management', function () {
    $employee = User::factory()->create(['role' => 'employee', 'email_verified_at' => now()]);

    $this->actingAs($employee)
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

it('admin user cannot access user management', function () {
    $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

it('unauthenticated user cannot access user management', function () {
    $this->get(route('admin.users.index'))
        ->assertRedirectToRoute('login');
});

it('role validation fails with invalid role', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin', 'email_verified_at' => now()]);
    $employee = User::factory()->create(['role' => 'employee', 'email_verified_at' => now()]);

    $this->actingAs($superadmin)
        ->put(route('admin.users.update', $employee), [
            'role' => 'invalid_role',
        ])
        ->assertInvalid('role');

    expect($employee->fresh()->role)->toBe('employee');
});
