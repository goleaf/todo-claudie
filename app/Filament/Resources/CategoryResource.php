<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Actions;
use Filament\Forms\Components as FormComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    public static function getNavigationLabel(): string
    {
        return __('filament.categories_navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.category_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.categories_plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make(__('filament.category_info_section'))
                    ->description(__('filament.category_info_description'))
                    ->schema([
                        FormComponents\TextInput::make('name')
                            ->label(__('filament.category_name_label'))
                            ->required()
                            ->maxLength(100)
                            ->placeholder(__('filament.category_name_placeholder'))
                            ->live(onBlur: true)
                            ->helperText(__('filament.category_name_helper'))
                            ->columnSpan(1),

                        FormComponents\ColorPicker::make('color')
                            ->label(__('filament.category_color_label'))
                            ->required()
                            ->default('#3b82f6')
                            ->helperText(__('filament.category_color_helper'))
                            ->columnSpan(1),

                        FormComponents\Select::make('icon')
                            ->label(__('filament.category_icon_label'))
                            ->options([
                                'heroicon-o-briefcase' => __('filament.icon_briefcase'),
                                'heroicon-o-home' => __('filament.icon_home'),
                                'heroicon-o-heart' => __('filament.icon_heart'),
                                'heroicon-o-light-bulb' => __('filament.icon_lightbulb'),
                                'heroicon-o-shopping-cart' => __('filament.icon_shopping'),
                                'heroicon-o-academic-cap' => __('filament.icon_academic'),
                                'heroicon-o-book-open' => __('filament.icon_book'),
                                'heroicon-o-code-bracket' => __('filament.icon_code'),
                            ])
                            ->searchable()
                            ->placeholder(__('filament.category_icon_placeholder'))
                            ->columnSpan(1),

                        FormComponents\Textarea::make('description')
                            ->label(__('filament.category_description_label'))
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder(__('filament.category_description_placeholder'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Components\Section::make(__('filament.statistics_section'))
                    ->schema([
                        FormComponents\Placeholder::make('notes_count')
                            ->label(__('filament.notes_count_label'))
                            ->content(fn (?Category $record): string => $record ? (string) $record->notes()->count() : '0'),

                        FormComponents\Placeholder::make('created_at')
                            ->label(__('filament.created_at_label'))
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
                    ->label(__('filament.category_name_label'))
                    ->searchable()
                    ->sortable()
                    ->description(fn (Category $record): ?string => $record->description)
                    ->formatStateUsing(function ($state, Category $record) {
                        $icon = $record->icon ? "<x-icon name='{$record->icon}' class='inline-block w-4 h-4' style='color: {$record->color}' />" : '';

                        return new HtmlString($icon.' '.e($state));
                    }),

                Tables\Columns\ColorColumn::make('color')
                    ->label(__('filament.color_column_label'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label(__('filament.notes_column_label'))
                    ->counts('notes')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.created_female_label'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('filament.updated_female_label'))
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('with_notes')
                    ->label(__('filament.with_notes_filter'))
                    ->query(fn (Builder $query): Builder => $query->has('notes')),

                Tables\Filters\Filter::make('empty')
                    ->label(__('filament.empty_categories_filter'))
                    ->query(fn (Builder $query): Builder => $query->doesntHave('notes')),

                Tables\Filters\SelectFilter::make('color')
                    ->label(__('filament.color_filter_label'))
                    ->options([
                        '#ef4444' => __('filament.color_red'),
                        '#f97316' => __('filament.color_orange'),
                        '#10b981' => __('filament.color_green'),
                        '#3b82f6' => __('filament.color_blue'),
                        '#8b5cf6' => __('filament.color_purple'),
                    ]),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->modalHeading(__('filament.delete_category_heading'))
                    ->modalDescription(__('filament.delete_category_description'))
                    ->modalSubmitActionLabel(__('filament.delete_category_submit')),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->modalHeading(__('filament.delete_categories_heading'))
                        ->modalDescription(__('filament.delete_categories_description'))
                        ->modalSubmitActionLabel(__('filament.delete_categories_submit')),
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
