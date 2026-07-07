<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MentorshipClass>
 */
class MentorshipClassFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $program = $this->faker->randomElement(['BSN', 'DPT', 'MLT', 'MBBS']);
        $academicSession = $this->faker->randomElement(['Semester 1', 'Semester 2', 'Semester 3', '2024-2025']);

        return [
            'name' => "{$program} - {$academicSession}",
            'program' => $program,
            'academic_session' => $academicSession,
        ];
    }
}
