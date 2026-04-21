<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create 
                            {email : The user email address}
                            {--name= : The user name (defaults to email prefix)}
                            {--password= : The user password (will prompt if not provided)}
                            {--role=employee : The user role (superadmin, admin, qhse, hod, employee)}
                            {--department= : The department ID or slug}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user with local credentials';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = strtolower($this->argument('email'));

        // Check if user already exists
        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            if ($this->confirm("User {$email} already exists. Update their password?")) {
                $password = $this->option('password') ?? $this->secret('Enter new password');
                $existingUser->update(['password' => Hash::make($password)]);
                $this->info("Password updated for {$email}");

                return self::SUCCESS;
            }

            return self::FAILURE;
        }

        // Get or generate name
        $name = $this->option('name') ?? ucwords(str_replace(['.', '_'], ' ', explode('@', $email)[0]));

        // Get password
        $password = $this->option('password') ?? $this->secret('Enter password for the user');
        if (empty($password)) {
            $this->error('Password is required.');

            return self::FAILURE;
        }

        // Validate role
        $role = $this->option('role');
        $validRoles = array_keys(User::ROLES);
        if (! in_array($role, $validRoles)) {
            $this->error('Invalid role. Valid roles: '.implode(', ', $validRoles));

            return self::FAILURE;
        }

        // Get department if provided
        $department = null;
        $departmentId = null;
        if ($deptOption = $this->option('department')) {
            $department = Department::where('id', $deptOption)
                ->orWhere('slug', $deptOption)
                ->first();
            if ($department) {
                $departmentId = $department->id;
            } else {
                $this->warn("Department '{$deptOption}' not found. Creating user without department.");
            }
        }

        // Create user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'department_id' => $departmentId,
            'email_verified_at' => now(),
        ]);

        $this->info('User created successfully!');
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role_name],
                ['Department', $department?->name ?? 'None'],
            ]
        );

        return self::SUCCESS;
    }
}
