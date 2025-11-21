<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $categoryTemplates = [
            ['name' => 'Work', 'color' => '#3B82F6', 'icon' => 'briefcase', 'description' => 'Work related notes and tasks'],
            ['name' => 'Personal', 'color' => '#10B981', 'icon' => 'user', 'description' => 'Personal notes and reminders'],
            ['name' => 'Ideas', 'color' => '#F59E0B', 'icon' => 'lightbulb', 'description' => 'Creative ideas and brainstorming'],
            ['name' => 'Study', 'color' => '#8B5CF6', 'icon' => 'book', 'description' => 'Study materials and learning notes'],
            ['name' => 'Projects', 'color' => '#EF4444', 'icon' => 'folder', 'description' => 'Project documentation and plans'],
            ['name' => 'Health', 'color' => '#EC4899', 'icon' => 'heart', 'description' => 'Health and fitness notes'],
            ['name' => 'Finance', 'color' => '#06B6D4', 'icon' => 'currency-dollar', 'description' => 'Financial planning and budgets'],
            ['name' => 'Shopping', 'color' => '#84CC16', 'icon' => 'shopping-cart', 'description' => 'Shopping lists and wishlists'],
        ];

        foreach ($users as $user) {
            // Create 3-5 random categories for each user
            $selectedCategories = collect($categoryTemplates)
                ->random(rand(3, 5))
                ->toArray();

            foreach ($selectedCategories as $categoryData) {
                Category::create([
                    'user_id' => $user->id,
                    'name' => $categoryData['name'],
                    'color' => $categoryData['color'],
                    'icon' => $categoryData['icon'],
                    'description' => $categoryData['description'],
                ]);
            }
        }
    }
}

