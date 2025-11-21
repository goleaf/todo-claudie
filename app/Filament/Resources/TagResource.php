<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TagResource\Pages;
use App\Models\Tag;
use Filament\Actions;
use Filament\Forms\Components as FormComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    public static function getNavigationLabel(): string
    {
        return __('filament.tags_navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.tag_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.tags_plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormComponents\TextInput::make('name')
                    ->label(__('filament.tag_name_label'))
                    ->required()
                    ->maxLength(50)
                    ->placeholder(__('filament.tag_name_placeholder'))
                    ->live(onBlur: true)
                    ->columnSpanFull(),

                FormComponents\TextInput::make('slug')
                    ->label(__('filament.tag_slug_label'))
                    ->maxLength(50)
                    ->disabled()
                    ->dehydrated()
                    ->helperText(__('filament.tag_slug_helper'))
                    ->columnSpanFull(),

                Components\Section::make(__('filament.statistics_section'))
                    ->schema([
                        FormComponents\Placeholder::make('notes_count')
                            ->label(__('filament.notes_count_label'))
                            ->content(fn (?Tag $record): string => $record ? (string) $record->notes()->count() : '0'),

                        FormComponents\Placeholder::make('created_at')
                            ->label(__('filament.created_at_label'))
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
                    ->label(__('filament.tag_name_label'))
                    ->searchable()
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('slug')
                    ->label(__('filament.tag_slug_label'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('notes_count')
                    ->label(__('filament.notes_column_label'))
                    ->counts('notes')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.created_column_label'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('filament.updated_column_label'))
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('with_notes')
                    ->label(__('filament.with_notes_filter'))
                    ->query(fn (Builder $query): Builder => $query->has('notes')),

                Tables\Filters\Filter::make('empty')
                    ->label(__('filament.empty_notes_filter'))
                    ->query(fn (Builder $query): Builder => $query->doesntHave('notes')),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->modalHeading(__('filament.delete_tag_heading'))
                    ->modalDescription(__('filament.delete_tag_description'))
                    ->modalSubmitActionLabel(__('filament.delete_tag_submit')),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->modalHeading(__('filament.delete_tags_heading'))
                        ->modalDescription(__('filament.delete_tags_description'))
                        ->modalSubmitActionLabel(__('filament.delete_tags_submit')),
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
