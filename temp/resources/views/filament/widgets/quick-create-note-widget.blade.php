<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Быстрое создание заметки
        </x-slot>

        <form wire:submit="create">
            {{ $this->form }}

            <div class="mt-4">
                <x-filament::button type="submit" icon="heroicon-o-plus">
                    Создать заметку
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>
</x-filament-widgets::widget>


