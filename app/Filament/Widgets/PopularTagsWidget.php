<?php

namespace App\Filament\Widgets;

use App\Models\Tag;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PopularTagsWidget extends BaseWidget
{
    protected static ?string $heading = 'Популярные теги';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'half';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Tag::where('user_id', auth()->id())
                    ->withCount('notes')
                    ->orderByDesc('notes_count')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Тег')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->size(fn (Tag $record): string => match (true) {
                        $record->notes_count >= 20 => 'lg',
                        $record->notes_count >= 10 => 'md',
                        default => 'sm',
                    })
                    ->color(fn (Tag $record): string => match (true) {
                        $record->notes_count >= 20 => 'success',
                        $record->notes_count >= 10 => 'info',
                        default => 'gray',
                    })
                    ->weight(fn (Tag $record): string => match (true) {
                        $record->notes_count >= 15 => 'bold',
                        $record->notes_count >= 8 => 'medium',
                        default => 'normal',
                    }),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label('Использований')
                    ->badge()
                    ->color(fn (Tag $record): string => match (true) {
                        $record->notes_count >= 20 => 'success',
                        $record->notes_count >= 10 => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->alignEnd(),
            ])
            ->actions([
                Tables\Actions\Action::make('filter')
                    ->label('Фильтровать')
                    ->icon('heroicon-o-funnel')
                    ->url(fn (Tag $record): string => route('filament.admin.resources.notes.index', [
                        'tableFilters[tags][values][0]' => $record->id
                    ])),
            ])
            ->paginated(false);
    }
}

