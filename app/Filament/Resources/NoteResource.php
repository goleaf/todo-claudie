<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NoteResource\Pages;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use Filament\Actions;
use Filament\Forms\Components as FormComponents;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class NoteResource extends Resource
{
    protected static ?string $model = Note::class;

    public static function getNavigationLabel(): string
    {
        return __('filament.notes_navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament.note_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.notes_plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make(__('filament.main_info_section'))
                    ->schema([
                        FormComponents\TextInput::make('title')
                            ->label(__('filament.note_title_label'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('filament.note_title_placeholder'))
                            ->live(onBlur: true)
                            ->columnSpanFull(),

                        FormComponents\RichEditor::make('content')
                            ->label(__('filament.note_content_label'))
                            ->placeholder(__('filament.note_content_placeholder'))
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'codeBlock',
                                'undo',
                                'redo',
                            ])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('notes-attachments')
                            ->columnSpanFull(),
                    ]),

                Components\Section::make(__('filament.organization_section'))
                    ->schema([
                        FormComponents\Select::make('category_id')
                            ->label(__('filament.note_category_label'))
                            ->relationship('category', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                            ->searchable()
                            ->preload()
                            ->placeholder(__('filament.note_category_placeholder'))
                            ->getOptionLabelFromRecordUsing(fn (Category $record) => new HtmlString(
                                '<span style="display: inline-flex; align-items: center; gap: 0.5rem;">'.
                                '<span style="width: 12px; height: 12px; border-radius: 50%; background-color: '.e($record->color).'; display: inline-block;"></span>'.
                                '<span>'.e($record->name).'</span>'.
                                '</span>'
                            ))
                            ->createOptionForm([
                                FormComponents\TextInput::make('name')
                                    ->label(__('filament.category_name_label'))
                                    ->required()
                                    ->maxLength(100),
                                FormComponents\ColorPicker::make('color')
                                    ->label(__('filament.category_color_label'))
                                    ->default('#3b82f6')
                                    ->required(),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $data['user_id'] = auth()->id();

                                return Category::create($data)->id;
                            }),

                        FormComponents\Select::make('tags')
                            ->label(__('filament.note_tags_label'))
                            ->relationship('tags', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->placeholder(__('filament.note_tags_placeholder'))
                            ->createOptionForm([
                                FormComponents\TextInput::make('name')
                                    ->label(__('filament.tag_name_label'))
                                    ->required()
                                    ->maxLength(50),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $data['user_id'] = auth()->id();
                                $data['slug'] = Str::slug($data['name']);

                                return Tag::create($data)->id;
                            }),
                    ])
                    ->columns(2),

                Components\Section::make(__('filament.settings_section'))
                    ->schema([
                        FormComponents\Toggle::make('is_pinned')
                            ->label(__('filament.pin_note_label'))
                            ->default(false)
                            ->helperText(__('filament.pin_note_helper')),

                        FormComponents\Toggle::make('is_favorite')
                            ->label(__('filament.favorite_note_label'))
                            ->default(false)
                            ->helperText(__('filament.favorite_note_helper')),

                        FormComponents\Toggle::make('is_archived')
                            ->label(__('filament.archive_note_label'))
                            ->default(false)
                            ->helperText(__('filament.archive_note_helper'))
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $set('archived_at', now());
                                } else {
                                    $set('archived_at', null);
                                }
                            }),

                        FormComponents\DateTimePicker::make('reminder_at')
                            ->label(__('filament.reminder_note_label'))
                            ->placeholder(__('filament.reminder_note_placeholder'))
                            ->minDate(now())
                            ->native(false),
                    ])
                    ->columns(3),

                Components\Section::make(__('filament.statistics_section'))
                    ->schema([
                        FormComponents\Placeholder::make('views_count')
                            ->label(__('filament.views_count_label'))
                            ->content(fn (?Note $record): string => $record ? (string) $record->views_count : '0'),

                        FormComponents\Placeholder::make('created_at')
                            ->label(__('filament.note_created_label'))
                            ->content(fn (?Note $record): string => $record ? $record->created_at->format('d.m.Y H:i') : '-'),

                        FormComponents\Placeholder::make('updated_at')
                            ->label(__('filament.note_updated_label'))
                            ->content(fn (?Note $record): string => $record ? $record->updated_at->format('d.m.Y H:i') : '-'),
                    ])
                    ->columns(3)
                    ->hidden(fn (?Note $record) => $record === null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('filament.note_title_label'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(50)
                    ->description(fn (Note $record): ?string => Str::limit(strip_tags($record->content ?? ''), 100))
                    ->formatStateUsing(function ($state, Note $record) {
                        $icons = '';
                        if ($record->is_pinned) {
                            $icons .= '<x-icon name="heroicon-o-paper-clip" class="inline-block w-4 h-4 text-blue-500" /> ';
                        }
                        if ($record->is_favorite) {
                            $icons .= '<x-icon name="heroicon-o-star" class="inline-block w-4 h-4 text-yellow-500" /> ';
                        }

                        return new HtmlString($icons.e($state));
                    }),

                Tables\Columns\TextColumn::make('category.name')
                    ->label(__('filament.note_category_label'))
                    ->sortable()
                    ->toggleable()
                    ->badge()
                    ->getStateUsing(fn (Note $record): string => $record->category ? $record->category->name : __('filament.no_category'))
                    ->color(fn (Note $record): string|array => $record->category
                            ? $record->category->color
                            : 'gray'
                    ),

                Tables\Columns\TextColumn::make('tags.name')
                    ->label(__('filament.note_tags_label'))
                    ->badge()
                    ->separator(',')
                    ->limit(3)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('filament.note_status_label'))
                    ->sortable()
                    ->badge()
                    ->getStateUsing(function (Note $record): string {
                        if ($record->is_archived) {
                            return __('filament.status_archived');
                        }
                        if ($record->is_pinned) {
                            return __('filament.status_pinned');
                        }
                        if ($record->is_favorite) {
                            return __('filament.status_favorite');
                        }

                        return __('filament.status_active');
                    })
                    ->color(fn (string $state): string => match ($state) {
                        __('filament.status_active') => 'success',
                        __('filament.status_archived') => 'gray',
                        __('filament.status_pinned') => 'info',
                        __('filament.status_favorite') => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('views_count')
                    ->label(__('filament.views_count_label'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-o-eye'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.note_created_label'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label(__('filament.note_category_label'))
                    ->options(function () {
                        $categories = Category::where('user_id', auth()->id())
                            ->withCount('notes')
                            ->get()
                            ->mapWithKeys(function ($category) {
                                return [$category->id => "{$category->name} ({$category->notes_count})"];
                            })
                            ->toArray();

                        // Add "No category" option
                        $noCategoryCount = Note::where('user_id', auth()->id())
                            ->whereNull('category_id')
                            ->count();

                        return ['no_category' => __('filament.no_category')." ({$noCategoryCount})"] + $categories;
                    })
                    ->query(function (Builder $query, array $data) {
                        if (isset($data['value'])) {
                            if ($data['value'] === 'no_category') {
                                return $query->whereNull('category_id');
                            }

                            return $query->where('category_id', $data['value']);
                        }

                        return $query;
                    })
                    ->searchable()
                    ->native(false)
                    ->indicator(__('filament.note_category_label')),

                Tables\Filters\SelectFilter::make('tags')
                    ->label(__('filament.note_tags_label'))
                    ->relationship('tags', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->indicator(__('filament.tags_indicator')),

                Tables\Filters\Filter::make('is_pinned')
                    ->label(__('filament.pinned_filter'))
                    ->query(fn (Builder $query): Builder => $query->where('is_pinned', true))
                    ->toggle(),

                Tables\Filters\Filter::make('is_favorite')
                    ->label(__('filament.favorites_filter'))
                    ->query(fn (Builder $query): Builder => $query->where('is_favorite', true))
                    ->toggle(),

                Tables\Filters\Filter::make('is_archived')
                    ->label(__('filament.archived_filter'))
                    ->query(fn (Builder $query): Builder => $query->where('is_archived', true))
                    ->toggle()
                    ->default(false),

                Tables\Filters\Filter::make('has_reminder')
                    ->label(__('filament.with_reminders_filter'))
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('reminder_at'))
                    ->toggle(),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        FormComponents\DatePicker::make('created_from')
                            ->label(__('filament.created_from_label'))
                            ->placeholder(__('filament.pick_date_placeholder')),
                        FormComponents\DatePicker::make('created_until')
                            ->label(__('filament.created_until_label'))
                            ->placeholder(__('filament.pick_date_placeholder')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators[] = __('filament.created_from_indicator').' '.$data['created_from'];
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators[] = __('filament.created_until_indicator').' '.$data['created_until'];
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),

                Actions\Action::make('toggle_pin')
                    ->label(fn (Note $record): string => $record->is_pinned ? __('filament.unpin_action') : __('filament.pin_action'))
                    ->icon('heroicon-o-paper-clip')
                    ->action(function (Note $record) {
                        $record->update(['is_pinned' => ! $record->is_pinned]);
                        Notification::make()
                            ->title($record->is_pinned ? __('filament.note_pinned_notification') : __('filament.note_unpinned_notification'))
                            ->success()
                            ->send();
                    }),

                Actions\Action::make('toggle_favorite')
                    ->label(fn (Note $record): string => $record->is_favorite ? __('filament.remove_from_favorites_action') : __('filament.add_to_favorites_action'))
                    ->icon('heroicon-o-star')
                    ->action(function (Note $record) {
                        $record->update(['is_favorite' => ! $record->is_favorite]);
                        Notification::make()
                            ->title($record->is_favorite ? __('filament.added_to_favorites_notification') : __('filament.removed_from_favorites_notification'))
                            ->success()
                            ->send();
                    }),

                Actions\Action::make('toggle_archive')
                    ->label(fn (Note $record): string => $record->is_archived ? __('filament.unarchive_action') : __('filament.archive_action'))
                    ->icon('heroicon-o-archive-box')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Note $record): string => $record->is_archived ? __('filament.unarchive_note_heading') : __('filament.archive_note_heading'))
                    ->action(function (Note $record) {
                        $newState = ! $record->is_archived;
                        $record->update([
                            'is_archived' => $newState,
                            'archived_at' => $newState ? now() : null,
                        ]);
                        Notification::make()
                            ->title($newState ? __('filament.note_archived_notification') : __('filament.note_unarchived_notification'))
                            ->success()
                            ->send();
                    }),

                Actions\ReplicateAction::make()
                    ->label(__('filament.duplicate_action'))
                    ->excludeAttributes(['views_count', 'tags_count'])
                    ->beforeReplicaSaved(function (Note $replica, Note $original): void {
                        $replica->title .= __('filament.copy_suffix');
                        $replica->user_id = auth()->id();
                    })
                    ->after(function (Note $replica, Note $original) {
                        $replica->tags()->sync($original->tags()->pluck('tags.id'));

                        Notification::make()
                            ->title(__('filament.note_duplicated_notification'))
                            ->body(__('filament.note_duplicated_body'))
                            ->success()
                            ->send();
                    })
                    ->successNotificationTitle(__('filament.note_duplicated_notification')),

                Actions\DeleteAction::make()
                    ->modalHeading(__('filament.delete_note_heading'))
                    ->modalDescription(__('filament.delete_note_description'))
                    ->modalSubmitActionLabel(__('filament.delete_note_submit')),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->modalHeading(__('filament.delete_notes_heading'))
                        ->modalDescription(__('filament.delete_notes_description'))
                        ->modalSubmitActionLabel(__('filament.delete_notes_submit')),

                    Actions\BulkAction::make('change_category')
                        ->label(__('filament.change_category_action'))
                        ->icon('heroicon-o-folder')
                        ->form([
                            FormComponents\Select::make('category_id')
                                ->label(__('filament.note_category_label'))
                                ->options(fn () => Category::where('user_id', auth()->id())->pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $records->each->update(['category_id' => $data['category_id']]);
                            Notification::make()
                                ->title(__('filament.category_changed_notification').' '.$records->count().' '.__('filament.notes_suffix'))
                                ->success()
                                ->send();
                        }),

                    Actions\BulkAction::make('archive')
                        ->label(__('filament.archive_bulk_action'))
                        ->icon('heroicon-o-archive-box')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update([
                                'is_archived' => true,
                                'archived_at' => now(),
                            ]);
                            Notification::make()
                                ->title(__('filament.archived_notification').' '.$records->count().' '.__('filament.notes_suffix'))
                                ->success()
                                ->send();
                        }),

                    Actions\BulkAction::make('pin')
                        ->label(__('filament.pin_bulk_action'))
                        ->icon('heroicon-o-paper-clip')
                        ->action(function (Collection $records) {
                            $records->each->update(['is_pinned' => true]);
                            Notification::make()
                                ->title(__('filament.pinned_notification').' '.$records->count().' '.__('filament.notes_suffix'))
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('is_pinned')->orderByDesc('created_at'))
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->where('user_id', auth()->id())
                ->with(['category', 'tags'])
                ->withCount('tags')
            );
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
            'index' => Pages\ListNotes::route('/'),
            'create' => Pages\CreateNote::route('/create'),
            'view' => Pages\ViewNote::route('/{record}'),
            'edit' => Pages\EditNote::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}
