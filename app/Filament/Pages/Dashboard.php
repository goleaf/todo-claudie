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
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Livewire\Attributes\On;

class Dashboard extends BaseDashboard
{
    public static function getNavigationLabel(): string
    {
        return __('filament.dashboard_navigation_label');
    }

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
            return ! in_array($widget, $hiddenWidgets);
        }));
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configure')
                ->label(__('filament.configure_widgets_button'))
                ->icon('heroicon-o-cog-6-tooth')
                ->color('gray')
                ->form([
                    CheckboxList::make('visible_widgets')
                        ->label(__('filament.visible_widgets_label'))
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
            NotesStatsWidget::class => __('filament.widget_notes_stats'),
            CategoryDistributionWidget::class => __('filament.widget_category_distribution'),
            PopularTagsWidget::class => __('filament.widget_popular_tags'),
            RecentNotesWidget::class => __('filament.widget_recent_notes'),
            QuickCreateNoteWidget::class => __('filament.widget_quick_create'),
            RemindersWidget::class => __('filament.widget_reminders'),
            ActivityGraphWidget::class => __('filament.widget_activity_graph'),
            AchievementsWidget::class => __('filament.widget_achievements'),
        ];
    }

    public function getVisibleWidgets(): array
    {
        $hiddenWidgets = auth()->user()->dashboardPreference?->hidden_widgets ?? [];
        $allWidgets = array_keys($this->getWidgetOptions());

        return array_values(array_filter($allWidgets, function ($widget) use ($hiddenWidgets) {
            return ! in_array($widget, $hiddenWidgets);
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
            ->title(__('filament.settings_saved_title'))
            ->body(__('filament.settings_saved_body'))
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
            ->title(__('filament.widget_order_saved_title'))
            ->success()
            ->send();
    }

    public function getColumns(): int|array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'xl' => 3,
        ];
    }

    public function getTitle(): string
    {
        $userName = auth()->user()->name ?? __('filament.default_user_name');
        $greeting = $this->getGreeting();

        return "{$greeting}, {$userName}!";
    }

    protected function getGreeting(): string
    {
        $hour = now()->hour;

        return match (true) {
            $hour < 6 => __('filament.greeting_night'),
            $hour < 12 => __('filament.greeting_morning'),
            $hour < 18 => __('filament.greeting_afternoon'),
            default => __('filament.greeting_evening'),
        };
    }

    public function getHeading(): string
    {
        return $this->getTitle();
    }
}
