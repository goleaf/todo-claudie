<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Note;
use Filament\Widgets\ChartWidget;

class CategoryDistributionWidget extends ChartWidget
{
    public function getHeading(): ?string
    {
        return __('filament.category_distribution_heading');
    }

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'half';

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
            $labels[] = __('filament.no_category');
            $data[] = $notesWithoutCategory;
            $colors[] = '#9ca3af';
        }

        // Calculate percentages for labels
        $total = array_sum($data);
        $labelsWithPercentage = [];
        foreach ($labels as $index => $label) {
            $count = $data[$index];
            $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
            $labelsWithPercentage[] = "{$label} ({$count} - {$percentage}%)";
        }

        return [
            'datasets' => [
                [
                    'label' => __('filament.notes_count_label'),
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labelsWithPercentage,
        ];
    }

    public function getType(): string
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
            'responsive' => true,
            'maintainAspectRatio' => true,
        ];
    }

    public function getCachedData(): array
    {
        return parent::getCachedData();
    }
}
