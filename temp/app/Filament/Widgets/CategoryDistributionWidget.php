<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Note;
use Filament\Widgets\ChartWidget;

class CategoryDistributionWidget extends ChartWidget
{
    protected static ?string $heading = 'Распределение заметок по категориям';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'half';

    protected function getData(): array
    {
        $userId = auth()->id();

        $categoriesData = Category::where('user_id', $userId)
            ->withCount('notes')
            ->whereHas('notes')
            ->get();

        $notesWithoutCategory = Note::where('user_id', $userId)
            ->whereNull('category_id')
            ->count();

        $labels = $categoriesData->pluck('name')->toArray();
        $data = $categoriesData->pluck('notes_count')->toArray();
        $colors = $categoriesData->pluck('color')->toArray();

        if ($notesWithoutCategory > 0) {
            $labels[] = 'Без категории';
            $data[] = $notesWithoutCategory;
            $colors[] = '#9ca3af';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Количество заметок',
                    'data' => $data,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}

