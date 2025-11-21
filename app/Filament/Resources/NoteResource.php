<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NoteResource\Pages;
use App\Models\Category;
use App\Models\Note;
use App\Models\Tag;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components as Components;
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

    protected static ?string $navigationLabel = 'Заметки';

    protected static ?string $modelLabel = 'заметку';

    protected static ?string $pluralModelLabel = 'Заметки';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make('Основная информация')
                    ->schema([
                        Components\TextInput::make('title')
                            ->label('Заголовок')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Введите название заметки...')
                            ->live(onBlur: true)
                            ->columnSpanFull(),

                        Components\RichEditor::make('content')
                            ->label('Содержимое')
                            ->placeholder('Начните писать вашу заметку...')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'heading',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'codeBlock',
                                'undo',
                                'redo',
                            ])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('notes-attachments')
                            ->minHeight('300px')
                            ->columnSpanFull(),
                    ]),

                Components\Section::make('Организация')
                    ->schema([
                        Components\Select::make('category_id')
                            ->label('Категория')
                            ->relationship('category', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                            ->searchable()
                            ->preload()
                            ->placeholder('Выберите категорию')
                            ->getOptionLabelFromRecordUsing(fn (Category $record) => new HtmlString(
                                '<span style="display: inline-flex; align-items: center; gap: 0.5rem;">' .
                                '<span style="width: 12px; height: 12px; border-radius: 50%; background-color: ' . e($record->color) . '; display: inline-block;"></span>' .
                                '<span>' . e($record->name) . '</span>' .
                                '</span>'
                            ))
                            ->createOptionForm([
                                Components\TextInput::make('name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(100),
                                Components\ColorPicker::make('color')
                                    ->label('Цвет')
                                    ->default('#3b82f6')
                                    ->required(),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $data['user_id'] = auth()->id();
                                return Category::create($data)->id;
                            }),

                        Components\Select::make('tags')
                            ->label('Теги')
                            ->relationship('tags', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->placeholder('Выберите или создайте теги')
                            ->createOptionForm([
                                Components\TextInput::make('name')
                                    ->label('Название')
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

                Components\Section::make('Настройки')
                    ->schema([
                        Components\Toggle::make('is_pinned')
                            ->label('Закрепить заметку')
                            ->default(false)
                            ->helperText('Закрепленные заметки всегда наверху списка'),

                        Components\Toggle::make('is_favorite')
                            ->label('Добавить в избранное')
                            ->default(false)
                            ->helperText('Быстрый доступ к важным заметкам'),

                        Components\Toggle::make('is_archived')
                            ->label('Архивировать')
                            ->default(false)
                            ->helperText('Архивированные заметки скрыты из основного списка')
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $set('archived_at', now());
                                } else {
                                    $set('archived_at', null);
                                }
                            }),

                        Components\DateTimePicker::make('reminder_at')
                            ->label('Напоминание')
                            ->placeholder('Установить напоминание')
                            ->minDate(now())
                            ->native(false),
                    ])
                    ->columns(3),

                Components\Section::make('Статистика')
                    ->schema([
                        Components\Placeholder::make('views_count')
                            ->label('Просмотров')
                            ->content(fn (?Note $record): string => $record ? (string) $record->views_count : '0'),

                        Components\Placeholder::make('created_at')
                            ->label('Создана')
                            ->content(fn (?Note $record): string => $record ? $record->created_at->format('d.m.Y H:i') : '-'),

                        Components\Placeholder::make('updated_at')
                            ->label('Обновлена')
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
                    ->label('Заголовок')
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
                        return new HtmlString($icons . e($state));
                    }),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Категория')
                    ->sortable()
                    ->toggleable()
                    ->badge()
                    ->getStateUsing(fn (Note $record): string => $record->category ? $record->category->name : 'Без категории')
                    ->color(fn (Note $record): string|array =>
                        $record->category
                            ? $record->category->color
                            : 'gray'
                    ),

                Tables\Columns\TextColumn::make('tags.name')
                    ->label('Теги')
                    ->badge()
                    ->separator(',')
                    ->limit(3)
                    ->limitedRemainingText()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->sortable()
                    ->badge()
                    ->getStateUsing(function (Note $record): string {
                        if ($record->is_archived) return 'Архивирована';
                        if ($record->is_pinned) return 'Закреплена';
                        if ($record->is_favorite) return 'Избранная';
                        return 'Активная';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Активная' => 'success',
                        'Архивирована' => 'gray',
                        'Закреплена' => 'info',
                        'Избранная' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Просмотров')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-o-eye'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Категория')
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

                        return ['no_category' => "Без категории ({$noCategoryCount})"] + $categories;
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
                    ->indicator('Категория'),

                Tables\Filters\SelectFilter::make('tags')
                    ->label('Теги')
                    ->relationship('tags', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->indicator('Теги'),

                Tables\Filters\Filter::make('is_pinned')
                    ->label('Закрепленные')
                    ->query(fn (Builder $query): Builder => $query->where('is_pinned', true))
                    ->toggle(),

                Tables\Filters\Filter::make('is_favorite')
                    ->label('Избранные')
                    ->query(fn (Builder $query): Builder => $query->where('is_favorite', true))
                    ->toggle(),

                Tables\Filters\Filter::make('is_archived')
                    ->label('Архивированные')
                    ->query(fn (Builder $query): Builder => $query->where('is_archived', true))
                    ->toggle()
                    ->default(false),

                Tables\Filters\Filter::make('has_reminder')
                    ->label('С напоминаниями')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('reminder_at'))
                    ->toggle(),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Components\DatePicker::make('created_from')
                            ->label('Создана от')
                            ->placeholder('Выберите дату'),
                        Components\DatePicker::make('created_until')
                            ->label('Создана до')
                            ->placeholder('Выберите дату'),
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
                            $indicators[] = 'Создана от ' . $data['created_from'];
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators[] = 'Создана до ' . $data['created_until'];
                        }
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->mutateRecordDataUsing(function (array $data, Note $record): array {
                        $record->increment('views_count');
                        return $data;
                    }),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('toggle_pin')
                    ->label(fn (Note $record): string => $record->is_pinned ? 'Открепить' : 'Закрепить')
                    ->icon('heroicon-o-paper-clip')
                    ->action(function (Note $record) {
                        $record->update(['is_pinned' => !$record->is_pinned]);
                        Notification::make()
                            ->title($record->is_pinned ? 'Заметка закреплена' : 'Заметка откреплена')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('toggle_favorite')
                    ->label(fn (Note $record): string => $record->is_favorite ? 'Убрать из избранного' : 'В избранное')
                    ->icon('heroicon-o-star')
                    ->action(function (Note $record) {
                        $record->update(['is_favorite' => !$record->is_favorite]);
                        Notification::make()
                            ->title($record->is_favorite ? 'Добавлено в избранное' : 'Убрано из избранного')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('toggle_archive')
                    ->label(fn (Note $record): string => $record->is_archived ? 'Разархивировать' : 'Архивировать')
                    ->icon('heroicon-o-archive-box')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Note $record): string => $record->is_archived ? 'Разархивировать заметку?' : 'Архивировать заметку?')
                    ->action(function (Note $record) {
                        $newState = !$record->is_archived;
                        $record->update([
                            'is_archived' => $newState,
                            'archived_at' => $newState ? now() : null,
                        ]);
                        Notification::make()
                            ->title($newState ? 'Заметка архивирована' : 'Заметка разархивирована')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\ReplicateAction::make()
                    ->label('Дублировать')
                    ->excludeAttributes(['views_count'])
                    ->beforeReplicaSaved(function (Note $replica): void {
                        $replica->title .= ' (копия)';
                        $replica->user_id = auth()->id();
                    })
                    ->successNotificationTitle('Заметка продублирована')
                    ->after(function (Note $replica) {
                        Notification::make()
                            ->title('Заметка продублирована')
                            ->body('Вы можете сразу отредактировать её')
                            ->success()
                            ->actions([
                                \Filament\Notifications\Actions\Action::make('edit')
                                    ->label('Редактировать')
                                    ->url(NoteResource::getUrl('edit', ['record' => $replica])),
                            ])
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Удалить заметку?')
                    ->modalDescription('Вы сможете восстановить её из корзины')
                    ->modalSubmitActionLabel('Да, удалить'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading('Удалить выбранные заметки?')
                        ->modalDescription('Вы сможете восстановить их из корзины')
                        ->modalSubmitActionLabel('Да, удалить'),

                    Tables\Actions\BulkAction::make('change_category')
                        ->label('Изменить категорию')
                        ->icon('heroicon-o-folder')
                        ->form([
                            Components\Select::make('category_id')
                                ->label('Категория')
                                ->options(fn () => Category::where('user_id', auth()->id())->pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $records->each->update(['category_id' => $data['category_id']]);
                            Notification::make()
                                ->title('Категория изменена для ' . $records->count() . ' заметок')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('archive')
                        ->label('Архивировать')
                        ->icon('heroicon-o-archive-box')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update([
                                'is_archived' => true,
                                'archived_at' => now(),
                            ]);
                            Notification::make()
                                ->title('Архивировано ' . $records->count() . ' заметок')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('pin')
                        ->label('Закрепить')
                        ->icon('heroicon-o-paper-clip')
                        ->action(function (Collection $records) {
                            $records->each->update(['is_pinned' => true]);
                            Notification::make()
                                ->title('Закреплено ' . $records->count() . ' заметок')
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

