<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $noteTitles = [
            'Meeting Notes - Q4 Planning',
            'Project Ideas for 2024',
            'Grocery Shopping List',
            'Book Recommendations',
            'Workout Routine',
            'Birthday Gift Ideas',
            'Travel Plans - Summer Vacation',
            'Recipe: Homemade Pizza',
            'Car Maintenance Schedule',
            'Home Improvement Projects',
            'Learning Goals',
            'Budget Planning',
            'Client Requirements',
            'Code Review Notes',
            'Design Mockups Feedback',
            'Team Building Activities',
            'Marketing Campaign Ideas',
            'Website Redesign Tasks',
            'Product Feature Requests',
            'Customer Feedback Summary',
        ];

        $noteContents = [
            'This is a detailed note with important information that needs to be tracked and managed.',
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.',
            'Important points to remember:\n1. First point\n2. Second point\n3. Third point',
            'Research findings and observations that need further investigation.',
            'Quick note for future reference and follow-up actions.',
            'Detailed documentation with step-by-step instructions and guidelines.',
            'Summary of key decisions and action items from recent discussions.',
            'Brainstorming session results with potential solutions and next steps.',
            'Collection of resources, links, and references for the project.',
            'Personal thoughts and reflections on recent experiences.',
        ];

        foreach ($users as $user) {
            $categories = Category::where('user_id', $user->id)->get();
            $tags = Tag::where('user_id', $user->id)->get();

            if ($categories->isEmpty()) {
                continue;
            }

            // Create 10-20 notes for each user
            $noteCount = rand(10, 20);

            for ($i = 0; $i < $noteCount; $i++) {
                $note = Note::create([
                    'user_id' => $user->id,
                    'category_id' => $categories->random()->id,
                    'title' => $noteTitles[array_rand($noteTitles)],
                    'content' => $noteContents[array_rand($noteContents)],
                    'is_pinned' => rand(0, 10) < 2, // 20% chance
                    'is_favorite' => rand(0, 10) < 3, // 30% chance
                    'is_archived' => rand(0, 10) < 2, // 20% chance
                    'archived_at' => rand(0, 10) < 2 ? now()->subDays(rand(1, 30)) : null,
                    'views_count' => rand(0, 100),
                    'reminder_at' => rand(0, 10) < 3 ? now()->addDays(rand(1, 30)) : null,
                ]);

                // Attach 1-4 random tags to each note
                if ($tags->isNotEmpty()) {
                    $randomTags = $tags->random(min(rand(1, 4), $tags->count()));
                    $note->tags()->attach($randomTags->pluck('id'));
                }
            }
        }
    }
}

