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
                    ->sortable(),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label('Использований')
                    ->badge()
                    ->color('success')
                    ->sortable(),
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

