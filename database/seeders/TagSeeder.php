<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $tagNames = [
            'urgent',
            'important',
            'todo',
            'in-progress',
            'completed',
            'bug',
            'feature',
            'documentation',
            'meeting',
            'review',
            'research',
            'design',
            'development',
            'testing',
            'deployment',
            'maintenance',
            'priority-high',
            'priority-medium',
            'priority-low',
            'archived',
        ];

        foreach ($users as $user) {
            // Create 5-10 random tags for each user
            $selectedTags = collect($tagNames)
                ->random(rand(5, 10))
                ->toArray();

            foreach ($selectedTags as $tagName) {
                Tag::create([
                    'user_id' => $user->id,
                    'name' => $tagName,
                    'slug' => Str::slug($tagName),
                ]);
            }
        }
    }
}

