<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ResetUserPasswordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newPassword = Hash::make('Reset@001');

        // Update all users except admin and superadmin
        User::whereIn('role', ['employee', 'hod', 'qhse'])
            ->update(['password' => $newPassword]);

        $this->command->info('✅ Successfully reset passwords for employee, hod, and qhse roles to: Reset@001');
    }
}
