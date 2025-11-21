<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Note;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Widgets\Widget;

class QuickCreateNoteWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.widgets.quick-create-note-widget';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('filament.note_title_label'))
                    ->required()
                    ->maxLength(255)
                    ->placeholder(__('filament.note_title_placeholder'))
                    ->autofocus(),

                Textarea::make('content')
                    ->label(__('filament.content_label'))
                    ->rows(3)
                    ->placeholder(__('filament.content_placeholder'))
                    ->columnSpanFull(),

                Select::make('category_id')
                    ->label(__('filament.category_label'))
                    ->options(fn () => Category::where('user_id', auth()->id())->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->placeholder(__('filament.category_placeholder')),

                Checkbox::make('is_pinned')
                    ->label(__('filament.pin_label')),

                Checkbox::make('is_favorite')
                    ->label(__('filament.favorite_label')),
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
            ->title(__('filament.note_created_title'))
            ->body(__('filament.note_created_body'))
            ->success()
            ->actions([
                Action::make('view')
                    ->label(__('filament.open_button'))
                    ->url(route('filament.admin.resources.notes.view', ['record' => $note])),
                Action::make('edit')
                    ->label(__('filament.edit_button'))
                    ->url(route('filament.admin.resources.notes.edit', ['record' => $note])),
            ])
            ->send();
    }
}
