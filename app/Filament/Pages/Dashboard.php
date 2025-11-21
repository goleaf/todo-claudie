<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AchievementsWidget;
use App\Filament\Widgets\ActivityGraphWidget;
use App\Filament\Widgets\CategoryDistributionWidget;
use App\Filament\Widgets\NotesStatsWidget;
use App\Filament\Widgets\PopularTagsWidget;
use App\Filament\Widgets\QuickCreateNoteWidget;
use App\Filament\Widgets\RecentNotesWidget;
use App\Filament\Widgets\RemindersWidget;
use App\Models\UserDashboardPreference;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Livewire\Attributes\On;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Панель управления';

    protected string $view = 'filament.pages.dashboard';

    public array $widgetOrder = [];

    public function mount(): void
    {
        $this->loadPreferences();
    }

    protected function loadPreferences(): void
    {
        $preference = auth()->user()->dashboardPreference;
        $this->widgetOrder = $preference?->widget_order ?? $this->getDefaultWidgetOrder();
    }

    protected function getDefaultWidgetOrder(): array
    {
        return [
            NotesStatsWidget::class,
            CategoryDistributionWidget::class,
            PopularTagsWidget::class,
            RecentNotesWidget::class,
            QuickCreateNoteWidget::class,
            RemindersWidget::class,
            ActivityGraphWidget::class,
            AchievementsWidget::class,
        ];
    }

    public function getWidgets(): array
    {
        $allWidgets = $this->widgetOrder ?: $this->getDefaultWidgetOrder();
        $hiddenWidgets = auth()->user()->dashboardPreference?->hidden_widgets ?? [];

        return array_values(array_filter($allWidgets, function ($widget) use ($hiddenWidgets) {
            return !in_array($widget, $hiddenWidgets);
        }));
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configure')
                ->label('Настроить виджеты')
                ->icon('heroicon-o-cog-6-tooth')
                ->color('gray')
                ->form([
                    CheckboxList::make('visible_widgets')
                        ->label('Видимые виджеты')
                        ->options($this->getWidgetOptions())
                        ->default($this->getVisibleWidgets())
                        ->columns(2),
                ])
                ->action(function (array $data) {
                    $this->saveWidgetVisibility($data['visible_widgets']);
                }),
        ];
    }

    protected function getWidgetOptions(): array
    {
        return [
            NotesStatsWidget::class => 'Статистика заметок',
            CategoryDistributionWidget::class => 'Распределение по категориям',
            PopularTagsWidget::class => 'Популярные теги',
            RecentNotesWidget::class => 'Последние заметки',
            QuickCreateNoteWidget::class => 'Быстрое создание',
            RemindersWidget::class => 'Напоминания',
            ActivityGraphWidget::class => 'График активности',
            AchievementsWidget::class => 'Достижения',
        ];
    }

    public function getVisibleWidgets(): array
    {
        $hiddenWidgets = auth()->user()->dashboardPreference?->hidden_widgets ?? [];
        $allWidgets = array_keys($this->getWidgetOptions());

        return array_values(array_filter($allWidgets, function ($widget) use ($hiddenWidgets) {
            return !in_array($widget, $hiddenWidgets);
        }));
    }

    protected function saveWidgetVisibility(array $visibleWidgets): void
    {
        $allWidgets = array_keys($this->getWidgetOptions());
        $hiddenWidgets = array_values(array_diff($allWidgets, $visibleWidgets));

        $preference = auth()->user()->dashboardPreference()->firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $preference->update([
            'hidden_widgets' => $hiddenWidgets,
        ]);

        Notification::make()
            ->title('Настройки сохранены')
            ->body('Видимость виджетов обновлена')
            ->success()
            ->send();

        $this->dispatch('refresh-widgets');
    }

    #[On('widget-order-updated')]
    public function updateWidgetOrder(array $order): void
    {
        $preference = auth()->user()->dashboardPreference()->firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $preference->update([
            'widget_order' => $order,
        ]);

        $this->widgetOrder = $order;

        Notification::make()
            ->title('Порядок виджетов сохранен')
            ->success()
            ->send();
    }

    public function getColumns(): int | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'xl' => 3,
        ];
    }

    public function getTitle(): string
    {
        $userName = auth()->user()->name ?? 'Пользователь';
        $greeting = $this->getGreeting();

        return "{$greeting}, {$userName}!";
    }

    protected function getGreeting(): string
    {
        $hour = now()->hour;

        return match (true) {
            $hour < 6 => 'Доброй ночи',
            $hour < 12 => 'Доброе утро',
            $hour < 18 => 'Добрый день',
            default => 'Добрый вечер',
        };
    }

    public function getHeading(): string
    {
        return $this->getTitle();
    }
}

