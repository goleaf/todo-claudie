<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class AchievementsWidget extends Widget
{
    protected string $view = 'filament.widgets.achievements-widget';

    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 'half';

    public function getViewData(): array
    {
        $userId = auth()->id();

        // Calculate streak
        $streak = $this->calculateStreak($userId);

        // Total words/characters
        $totalCharacters = Note::where('user_id', $userId)
            ->sum(DB::raw('LENGTH(content)'));

        $totalWords = Note::where('user_id', $userId)
            ->get()
            ->sum(function ($note) {
                return str_word_count(strip_tags($note->content ?? ''));
            });

        // Most productive category
        $topCategory = Category::where('user_id', $userId)
            ->withCount('notes')
            ->orderByDesc('notes_count')
            ->first();

        // Most used tag
        $topTag = Tag::where('user_id', $userId)
            ->withCount('notes')
            ->orderByDesc('notes_count')
            ->first();

        // Achievements
        $totalNotes = Note::where('user_id', $userId)->count();
        $achievements = [];

        if ($totalNotes >= 1) {
            $achievements[] = ['name' => __('filament.beginning_achievement'), 'icon' => '🎯', 'color' => 'gray'];
        }
        if ($totalNotes >= 10) {
            $achievements[] = ['name' => __('filament.novice_achievement'), 'icon' => '📝', 'color' => 'blue'];
        }
        if ($totalNotes >= 50) {
            $achievements[] = ['name' => __('filament.writer_achievement'), 'icon' => '✍️', 'color' => 'green'];
        }
        if ($totalNotes >= 100) {
            $achievements[] = ['name' => __('filament.archivist_achievement'), 'icon' => '📚', 'color' => 'purple'];
        }
        if ($totalNotes >= 500) {
            $achievements[] = ['name' => __('filament.master_achievement'), 'icon' => '🏆', 'color' => 'yellow'];
        }

        return [
            'streak' => $streak,
            'totalWords' => number_format($totalWords, 0, ',', ' '),
            'totalCharacters' => number_format($totalCharacters, 0, ',', ' '),
            'topCategory' => $topCategory,
            'topTag' => $topTag,
            'achievements' => $achievements,
        ];
    }

    protected function calculateStreak(int $userId): int
    {
        $dates = Note::where('user_id', $userId)
            ->select(DB::raw('DATE(created_at) as date'))
            ->distinct()
            ->orderByDesc('date')
            ->pluck('date')
            ->map(fn ($date) => \Carbon\Carbon::parse($date))
            ->toArray();

        if (empty($dates)) {
            return 0;
        }

        $streak = 0;
        $currentDate = now()->startOfDay();

        foreach ($dates as $date) {
            if ($date->isSameDay($currentDate)) {
                $streak++;
                $currentDate->subDay();
            } elseif ($date->isSameDay($currentDate->addDay())) {
                // Allow for current day not having notes yet
                continue;
            } else {
                break;
            }
        }

        return $streak;
    }
}
