<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            ['name' => 'Work', 'icon' => '💼', 'color' => '#3B82F6'],
            ['name' => 'Personal', 'icon' => '🏠', 'color' => '#10B981'],
            ['name' => 'Ideas', 'icon' => '💡', 'color' => '#F59E0B'],
            ['name' => 'Shopping', 'icon' => '🛒', 'color' => '#EC4899'],
            ['name' => 'Health', 'icon' => '🏥', 'color' => '#EF4444'],
            ['name' => 'Travel', 'icon' => '✈️', 'color' => '#8B5CF6'],
        ];

        $category = fake()->randomElement($categories);

        return [
            'user_id' => User::factory(),
            'name' => $category['name'],
            'icon' => $category['icon'],
            'color' => $category['color'],
            'description' => fake()->sentence(),
        ];
    }
}
