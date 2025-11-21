<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RemindersWidget extends BaseWidget
{
    protected static ?string $heading = 'Напоминания';

    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = 'full';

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
                    ->label('Заметка')
                    ->searchable()
                    ->limit(50)
                    ->url(fn (Note $record): string => route('filament.admin.resources.notes.view', ['record' => $record])),

                Tables\Columns\TextColumn::make('reminder_at')
                    ->label('Напоминание')
                    ->dateTime('d.m.Y H:i')
                    ->color(fn (Note $record): string => $record->reminder_at < now() ? 'danger' : 'success')
                    ->badge()
                    ->description(fn (Note $record): string => $record->reminder_at < now() 
                        ? 'Просрочено ' . $record->reminder_at->diffForHumans()
                        : 'Через ' . now()->diffForHumans($record->reminder_at, true)
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_done')
                    ->label('Выполнено')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Note $record) {
                        $record->update(['reminder_at' => null]);
                        Notification::make()
                            ->title('Напоминание отмечено выполненным')
                            ->success()
                            ->send();
                    }),
            ])
            ->paginated(false)
            ->emptyStateHeading('У вас нет активных напоминаний')
            ->emptyStateDescription('Установите напоминание при создании или редактировании заметки')
            ->emptyStateIcon('heroicon-o-bell-slash');
    }
}

