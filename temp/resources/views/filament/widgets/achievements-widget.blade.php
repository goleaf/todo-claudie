@php
    $data = $this->getViewData();
@endphp

<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Достижения и мотивация
        </x-slot>

        <div class="space-y-4">
            <!-- Streak -->
            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-orange-50 to-red-50 dark:from-orange-950 dark:to-red-950 rounded-lg">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🔥</span>
                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Серия дней</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Дней подряд с заметками</div>
                    </div>
                </div>
                <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">
                    {{ $data['streak'] }}
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 bg-blue-50 dark:bg-blue-950 rounded-lg">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Всего слов</div>
                    <div class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ $data['totalWords'] }}</div>
                </div>

                <div class="p-3 bg-purple-50 dark:bg-purple-950 rounded-lg">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Символов</div>
                    <div class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ $data['totalCharacters'] }}</div>
                </div>

                @if($data['topCategory'])
                <div class="p-3 bg-green-50 dark:bg-green-950 rounded-lg">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Топ категория</div>
                    <div class="text-sm font-semibold text-green-600 dark:text-green-400">{{ $data['topCategory']->name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $data['topCategory']->notes_count }} заметок</div>
                </div>
                @endif

                @if($data['topTag'])
                <div class="p-3 bg-yellow-50 dark:bg-yellow-950 rounded-lg">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Топ тег</div>
                    <div class="text-sm font-semibold text-yellow-600 dark:text-yellow-400">{{ $data['topTag']->name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $data['topTag']->notes_count }} заметок</div>
                </div>
                @endif
            </div>

            <!-- Achievements -->
            @if(!empty($data['achievements']))
            <div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Бейджи достижений</div>
                <div class="flex flex-wrap gap-2">
                    @foreach($data['achievements'] as $achievement)
                    <div class="inline-flex items-center gap-1 px-3 py-1 bg-{{ $achievement['color'] }}-100 dark:bg-{{ $achievement['color'] }}-900 text-{{ $achievement['color'] }}-800 dark:text-{{ $achievement['color'] }}-200 rounded-full text-sm font-medium">
                        <span>{{ $achievement['icon'] }}</span>
                        <span>{{ $achievement['name'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>


