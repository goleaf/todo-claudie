<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NotesStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $userId = auth()->id();
        $weekAgo = now()->subWeek();

        $totalNotes = Note::where('user_id', $userId)->count();
        $totalNotesLastWeek = Note::where('user_id', $userId)->where('created_at', '>=', $weekAgo)->count();
        $totalNotesChange = $totalNotes > 0 ? round(($totalNotesLastWeek / $totalNotes) * 100, 1) : 0;

        $activeNotes = Note::where('user_id', $userId)->where('is_archived', false)->count();
        $activePercentage = $totalNotes > 0 ? round(($activeNotes / $totalNotes) * 100, 1) : 0;

        $favoriteNotes = Note::where('user_id', $userId)->where('is_favorite', true)->count();

        $archivedNotes = Note::where('user_id', $userId)->where('is_archived', true)->count();

        return [
            Stat::make('Всего заметок', $totalNotes)
                ->description("{$totalNotesChange}% за последнюю неделю")
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->chart([$totalNotesLastWeek, $totalNotes])
                ->color('info')
                ->icon('heroicon-o-document-text')
                ->url(route('filament.admin.resources.notes.index')),

            Stat::make('Активных заметок', $activeNotes)
                ->description("{$activePercentage}% от общего количества")
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success')
                ->icon('heroicon-o-document-check')
                ->url(route('filament.admin.resources.notes.index')),

            Stat::make('Избранных заметок', $favoriteNotes)
                ->description('Важные заметки')
                ->descriptionIcon('heroicon-o-star')
                ->color('warning')
                ->icon('heroicon-o-star')
                ->url(route('filament.admin.resources.notes.index', ['tableFilters[is_favorite][isActive]' => true])),

            Stat::make('Архивированных заметок', $archivedNotes)
                ->description('В архиве')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('gray')
                ->icon('heroicon-o-archive-box')
                ->url(route('filament.admin.resources.notes.index', ['tableFilters[is_archived][isActive]' => true])),
        ];
    }
}

