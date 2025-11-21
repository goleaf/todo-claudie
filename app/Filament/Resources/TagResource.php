<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TagResource\Pages;
use App\Models\Tag;
use Filament\Resources\Resource;
use Filament\Schemas\Components as Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    protected static ?string $navigationLabel = 'Теги';

    protected static ?string $modelLabel = 'тег';

    protected static ?string $pluralModelLabel = 'Теги';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(50)
                    ->placeholder('Введите название тега...')
                    ->live(onBlur: true)
                    ->columnSpanFull(),

                Components\TextInput::make('slug')
                    ->label('Слаг')
                    ->maxLength(50)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Генерируется автоматически из названия')
                    ->columnSpanFull(),

                Components\Section::make('Статистика')
                    ->schema([
                        Components\Placeholder::make('notes_count')
                            ->label('Количество заметок')
                            ->content(fn (?Tag $record): string => $record ? (string) $record->notes()->count() : '0'),

                        Components\Placeholder::make('created_at')
                            ->label('Дата создания')
                            ->content(fn (?Tag $record): string => $record ? $record->created_at->format('d.m.Y H:i') : '-'),
                    ])
                    ->columns(2)
                    ->hidden(fn (?Tag $record) => $record === null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Слаг')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label('Заметок')
                    ->counts('notes')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлен')
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('with_notes')
                    ->label('С заметками')
                    ->query(fn (Builder $query): Builder => $query->has('notes')),

                Tables\Filters\Filter::make('empty')
                    ->label('Без заметок')
                    ->query(fn (Builder $query): Builder => $query->doesntHave('notes')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Удалить тег?')
                    ->modalDescription('Тег будет удален из всех заметок')
                    ->modalSubmitActionLabel('Да, удалить'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading('Удалить выбранные теги?')
                        ->modalDescription('Теги будут удалены из всех заметок')
                        ->modalSubmitActionLabel('Да, удалить'),
                ]),
            ])
            ->defaultSort('name', 'asc')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', auth()->id())->withCount('notes'));
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTags::route('/'),
            'create' => Pages\CreateTag::route('/create'),
            'edit' => Pages\EditTag::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}

