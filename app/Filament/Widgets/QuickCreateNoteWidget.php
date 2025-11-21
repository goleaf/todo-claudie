<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Note;
use Filament\Notifications\Notification;
use Filament\Schemas\Components as Components;
use Filament\Schemas\Schema;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;

class QuickCreateNoteWidget extends Widget
{
    protected string $view = 'filament.widgets.quick-create-note-widget';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\TextInput::make('title')
                    ->label('Заголовок')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Быстрая заметка...')
                    ->autofocus(),

                Components\Textarea::make('content')
                    ->label('Содержимое')
                    ->rows(3)
                    ->placeholder('Краткое содержание заметки...')
                    ->columnSpanFull(),

                Components\Select::make('category_id')
                    ->label('Категория')
                    ->options(fn () => Category::where('user_id', auth()->id())->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->placeholder('Выберите категорию'),

                Components\Checkbox::make('is_pinned')
                    ->label('Закрепить'),

                Components\Checkbox::make('is_favorite')
                    ->label('В избранное'),
            ])
            ->columns(3)
            ->statePath('data');
    }

    public function create(): void
    {
        $data = $this->form->getState();
        $data['user_id'] = auth()->id();

        $note = Note::create($data);

        $this->form->fill();

        Notification::make()
            ->title('Заметка создана!')
            ->body('Вы можете сразу открыть её для редактирования')
            ->success()
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label('Открыть')
                    ->url(route('filament.admin.resources.notes.view', ['record' => $note])),
                \Filament\Notifications\Actions\Action::make('edit')
                    ->label('Редактировать')
                    ->url(route('filament.admin.resources.notes.edit', ['record' => $note])),
            ])
            ->send();
    }
}

