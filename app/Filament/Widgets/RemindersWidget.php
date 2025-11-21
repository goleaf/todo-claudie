<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RemindersWidget extends BaseWidget
{
    protected static ?string $heading = null;

    public function getHeading(): ?string
    {
        return __('filament.reminders_heading');
    }

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Note::where('user_id', auth()->id())
                    ->whereNotNull('reminder_at')
                    ->orderBy('reminder_at', 'asc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('filament.note_label'))
                    ->searchable()
                    ->limit(50)
                    ->url(fn (Note $record): string => route('filament.admin.resources.notes.view', ['record' => $record])),

                Tables\Columns\TextColumn::make('reminder_at')
                    ->label(__('filament.reminder_label'))
                    ->dateTime('d.m.Y H:i')
                    ->color(fn (Note $record): string => $record->reminder_at < now() ? 'danger' : 'success')
                    ->badge()
                    ->description(fn (Note $record): string => $record->reminder_at < now()
                        ? __('filament.overdue').' '.$record->reminder_at->diffForHumans()
                        : __('filament.in_time').' '.now()->diffForHumans($record->reminder_at, true)
                    ),
            ])
            ->actions([
                Action::make('mark_done')
                    ->label(__('filament.mark_done'))
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Note $record) {
                        $record->update(['reminder_at' => null]);
                        Notification::make()
                            ->title(__('filament.reminder_marked_done'))
                            ->success()
                            ->send();
                    }),
            ])
            ->paginated(false)
            ->emptyStateHeading(__('filament.no_active_reminders'))
            ->emptyStateDescription(__('filament.set_reminder_description'))
            ->emptyStateIcon('heroicon-o-bell-slash');
    }
}
