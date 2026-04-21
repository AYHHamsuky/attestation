<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Engineering', 'slug' => 'engineering', 'emoji' => '⚙️'],
            ['name' => 'RPU (Resources Planning Unit)', 'slug' => 'rpu', 'emoji' => '📊'],
            ['name' => 'Corporate Services', 'slug' => 'admin', 'emoji' => '📋'],
            ['name' => 'Commercial', 'slug' => 'commercial', 'emoji' => '💼'],
            ['name' => 'Legal Department', 'slug' => 'legal-department', 'emoji' => '⚖️'],
            ['name' => 'Regulatory', 'slug' => 'regulatory', 'emoji' => '🏛️'],
            ['name' => 'Operations', 'slug' => 'operations', 'emoji' => '🛠️'],
            ['name' => 'Strategy', 'slug' => 'strategy', 'emoji' => '🎯'],
            ['name' => 'Finance', 'slug' => 'finance', 'emoji' => '💰'],
            ['name' => 'Internal Audit', 'slug' => 'internal-audit', 'emoji' => '🔍'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['slug' => $dept['slug']],
                $dept
            );
        }
    }
}
