<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ActivityGraphWidget extends ChartWidget
{
    protected static ?string $heading = 'График активности';

    protected static ?int $sort = 7;

    protected int | string | array $columnSpan = 'full';

    public ?string $filter = 'month';

    protected function getData(): array
    {
        $userId = auth()->id();
        $period = match ($this->filter) {
            'week' => now()->subWeek(),
            'year' => now()->subYear(),
            default => now()->subMonth(),
        };

        $data = Note::where('user_id', $userId)
            ->where('created_at', '>=', $period)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $values = [];

        $currentDate = $period->copy();
        $endDate = now();

        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('d.m');
            
            $dayData = $data->firstWhere('date', $dateStr);
            $values[] = $dayData ? $dayData->count : 0;

            $currentDate->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Созданных заметок',
                    'data' => $values,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getFilters(): ?array
    {
        return [
            'week' => 'Неделя',
            'month' => 'Месяц',
            'year' => 'Год',
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}

