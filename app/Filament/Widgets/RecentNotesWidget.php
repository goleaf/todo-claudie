<?php

namespace App\Filament\Widgets;

use App\Models\Note;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class RecentNotesWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Note::where('user_id', auth()->id())
                    ->with(['category'])
                    ->latest('updated_at')
                    ->limit(5)
            )
            ->heading('Последние заметки')
            ->description('5 недавно обновленных заметок')
            ->headerActions([
                Tables\Actions\Action::make('view_all')
                    ->label('Смотреть все заметки')
                    ->icon('heroicon-o-arrow-right')
                    ->url(route('filament.admin.resources.notes.index'))
                    ->color('primary'),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Заголовок')
                    ->searchable()
                    ->limit(40)
                    ->description(fn (Note $record): ?string => Str::limit(strip_tags($record->content ?? ''), 80))
                    ->formatStateUsing(function ($state, Note $record) {
                        $icons = '';
                        if ($record->is_pinned) {
                            $icons .= '<span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">📌 Закреплена</span> ';
                        }
                        if ($record->is_favorite) {
                            $icons .= '<span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-700/10">⭐ Избранная</span> ';
                        }
                        return new HtmlString($icons . e($state));
                    }),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Категория')
                    ->badge()
                    ->color('primary')
                    ->default('Без категории'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлена')
                    ->since()
                    ->dateTimeTooltip('d.m.Y H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Открыть')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Note $record): string => route('filament.admin.resources.notes.view', ['record' => $record])),
            ])
            ->paginated(false);
    }
}

