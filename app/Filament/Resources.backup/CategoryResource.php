<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components as Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationLabel = 'Категории';

    protected static ?string $modelLabel = 'категорию';

    protected static ?string $pluralModelLabel = 'Категории';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make('Информация о категории')
                    ->description('Основные данные категории')
                    ->schema([
                        Components\TextInput::make('name')
                            ->label('Название')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Например: Работа, Личное, Идеи')
                            ->live(onBlur: true)
                            ->helperText('Уникальное название для вашей категории')
                            ->columnSpan(1),

                        Components\ColorPicker::make('color')
                            ->label('Цвет')
                            ->required()
                            ->default('#3b82f6')
                            ->helperText('Выберите цвет для визуального отображения')
                            ->columnSpan(1),

                        Components\Select::make('icon')
                            ->label('Иконка')
                            ->options([
                                'heroicon-o-briefcase' => 'Портфель (работа)',
                                'heroicon-o-home' => 'Дом',
                                'heroicon-o-heart' => 'Сердце (личное)',
                                'heroicon-o-light-bulb' => 'Лампочка (идеи)',
                                'heroicon-o-shopping-cart' => 'Корзина (покупки)',
                                'heroicon-o-academic-cap' => 'Академическая шапка (обучение)',
                                'heroicon-o-book-open' => 'Книга',
                                'heroicon-o-code-bracket' => 'Код',
                            ])
                            ->searchable()
                            ->placeholder('Выберите иконку')
                            ->columnSpan(1),

                        Components\Textarea::make('description')
                            ->label('Описание')
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder('Краткое описание категории...')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Components\Section::make('Статистика')
                    ->schema([
                        Components\Placeholder::make('notes_count')
                            ->label('Количество заметок')
                            ->content(fn (?Category $record): string => $record ? (string) $record->notes()->count() : '0'),

                        Components\Placeholder::make('created_at')
                            ->label('Дата создания')
                            ->content(fn (?Category $record): string => $record ? $record->created_at->format('d.m.Y H:i') : '-'),
                    ])
                    ->columns(2)
                    ->hidden(fn (?Category $record) => $record === null),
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
                    ->description(fn (Category $record): ?string => $record->description)
                    ->formatStateUsing(function ($state, Category $record) {
                        $icon = $record->icon ? "<x-icon name='{$record->icon}' class='inline-block w-4 h-4' style='color: {$record->color}' />" : '';
                        return new HtmlString($icon . ' ' . e($state));
                    }),

                Tables\Columns\ColorColumn::make('color')
                    ->label('Цвет')
                    ->sortable(),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label('Заметок')
                    ->counts('notes')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлена')
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('with_notes')
                    ->label('С заметками')
                    ->query(fn (Builder $query): Builder => $query->has('notes')),

                Tables\Filters\Filter::make('empty')
                    ->label('Пустые категории')
                    ->query(fn (Builder $query): Builder => $query->doesntHave('notes')),

                Tables\Filters\SelectFilter::make('color')
                    ->label('Цвет')
                    ->options([
                        '#ef4444' => 'Красный',
                        '#f97316' => 'Оранжевый',
                        '#10b981' => 'Зеленый',
                        '#3b82f6' => 'Синий',
                        '#8b5cf6' => 'Фиолетовый',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Удалить категорию?')
                    ->modalDescription('Заметки этой категории не будут удалены')
                    ->modalSubmitActionLabel('Да, удалить'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading('Удалить выбранные категории?')
                        ->modalDescription('Заметки этих категорий не будут удалены')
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'view' => Pages\ViewCategory::route('/{record}'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}

