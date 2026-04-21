<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call department seeder first to ensure departments exist
        $this->call(DepartmentSeeder::class);

        // Get all departments for assignment
        $departments = \App\Models\Department::all();
        $engineeringDept = $departments->where('slug', 'engineering')->first() ?? $departments->first();
        $rPuDept = $departments->where('slug', 'rpu')->first() ?? $departments->last();

        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@kadunaelectric.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'department_id' => null, // Admin has no specific department
        ]);

        // Create HOD (Head of Department) user for Engineering department
        if ($engineeringDept) {
            User::factory()->create([
                'name' => 'Engr. John Obi',
                'email' => 'john.obi@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'hod',
                'department_id' => $engineeringDept->id,
            ]);
        }

        // Create HOD for RPU department
        if ($rPuDept) {
            User::factory()->create([
                'name' => 'Mallam Ibrahim Hassan',
                'email' => 'ibrahim.hassan@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'hod',
                'department_id' => $rPuDept->id,
            ]);
        }

        // Create QHSE user (no specific department)
        User::factory()->create([
            'name' => 'Dr. Fatima Yusufu',
            'email' => 'fatima.yusufu@kadunaelectric.com',
            'password' => bcrypt('password'),
            'role' => 'qhse',
            'department_id' => null,
        ]);

        // Create employee users for Engineering
        if ($engineeringDept) {
            User::factory()->create([
                'name' => 'Ade Olawale',
                'email' => 'ade.olawale@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'employee',
                'department_id' => $engineeringDept->id,
            ]);

            User::factory()->create([
                'name' => 'Chioma Ejiofor',
                'email' => 'chioma.ejiofor@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'employee',
                'department_id' => $engineeringDept->id,
            ]);
        }

        // Create employee users for RPU
        if ($rPuDept) {
            User::factory()->create([
                'name' => 'Akeeb Mohammed',
                'email' => 'akeeb.mohammed@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'employee',
                'department_id' => $rPuDept->id,
            ]);

            User::factory()->create([
                'name' => 'Zainab Ahmed',
                'email' => 'zainab.ahmed@kadunaelectric.com',
                'password' => bcrypt('password'),
                'role' => 'employee',
                'department_id' => $rPuDept->id,
            ]);
        }

        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'employee',
            'department_id' => $engineeringDept?->id,
        ]);

        // Call attestation template seeder
        $this->call(AttestationTemplateSeeder::class);
    }
}

