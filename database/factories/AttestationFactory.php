<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attestation>
 */
class AttestationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'middle_name' => $this->faker->optional()->firstName(),
            'payroll_id' => strtoupper($this->faker->unique()->bothify('PAY####')),
            'designation' => $this->faker->jobTitle(),
            'work_location' => $this->faker->city(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone_no' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'employee_signature' => $this->faker->firstName() . ' ' . $this->faker->lastName(),
            'employee_signed_date' => $this->faker->dateTime(),
            'department_id' => \App\Models\Department::factory(),
            'status' => 'pending',
            'submission_type' => 'employee',
            'year' => now()->year,
        ];
    }
}
