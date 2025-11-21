<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ActivityGraphWidget extends ChartWidget
{
    public function getHeading(): ?string
    {
        return __('filament.activity_graph_heading');
    }

    public function getDescription(): ?string
    {
        return __('filament.activity_graph_description');
    }

    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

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

        // Find peak activity (max value)
        $maxValue = ! empty($values) ? max($values) : 0;

        // Create point colors and sizes to highlight peak days
        $pointBackgroundColors = [];
        $pointBorderColors = [];
        $pointRadius = [];

        foreach ($values as $value) {
            if ($value > 0 && $value === $maxValue && $maxValue > 0) {
                // Peak activity - larger, highlighted point
                $pointBackgroundColors[] = 'rgb(239, 68, 68)'; // Red
                $pointBorderColors[] = 'rgb(239, 68, 68)';
                $pointRadius[] = 6;
            } elseif ($value > 0) {
                // Normal activity
                $pointBackgroundColors[] = 'rgb(59, 130, 246)'; // Blue
                $pointBorderColors[] = 'rgb(59, 130, 246)';
                $pointRadius[] = 4;
            } else {
                // No activity
                $pointBackgroundColors[] = 'rgba(59, 130, 246, 0.3)';
                $pointBorderColors[] = 'rgba(59, 130, 246, 0.3)';
                $pointRadius[] = 2;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => __('filament.created_notes_label'),
                    'data' => $values,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.3,
                    'pointBackgroundColor' => $pointBackgroundColors,
                    'pointBorderColor' => $pointBorderColors,
                    'pointRadius' => $pointRadius,
                    'pointHoverRadius' => 7,
                ],
            ],
            'labels' => $labels,
        ];
    }

    public function getType(): string
    {
        return 'line';
    }

    public function getFilters(): ?array
    {
        return [
            'week' => __('filament.week_filter'),
            'month' => __('filament.month_filter'),
            'year' => __('filament.year_filter'),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
                'tooltip' => [
                    'enabled' => true,
                    'mode' => 'index',
                    'intersect' => false,
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'titleColor' => 'rgb(255, 255, 255)',
                    'bodyColor' => 'rgb(255, 255, 255)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 1,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                    'title' => [
                        'display' => true,
                        'text' => __('filament.notes_count_axis'),
                    ],
                ],
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => __('filament.date_axis'),
                    ],
                ],
            ],
            'interaction' => [
                'mode' => 'nearest',
                'axis' => 'x',
                'intersect' => false,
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
