<?php

namespace App\Filament\Widgets;

use App\Models\Tag;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PopularTagsWidget extends BaseWidget
{
    public function getHeading(): ?string
    {
        return __('filament.popular_tags_heading');
    }

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'half';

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
                    ->label(__('filament.tag_label'))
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
                    ->label(__('filament.uses_label'))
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
                Action::make('filter')
                    ->label(__('filament.filter_button'))
                    ->icon('heroicon-o-funnel')
                    ->url(fn (Tag $record): string => route('filament.admin.resources.notes.index', [
                        'tableFilters[tags][values][0]' => $record->id,
                    ])),
            ])
            ->paginated(false);
    }
}
