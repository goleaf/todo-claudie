<x-filament-panels::page>
    <div
         wire:poll.30s
         x-data="dashboardSortable"
         x-init="initSortable()"
         class="filament-widgets-container">
        @php
            $widgets = $this->getWidgets();
            $columns = $this->getColumns();
        @endphp

        <div data-sortable-widgets
             class="grid gap-6 grid-cols-1 @if (is_array($columns)) md:grid-cols-{{ $columns['md'] ?? 2 }} xl:grid-cols-{{ $columns['xl'] ?? 3 }} @else md:grid-cols-2 xl:grid-cols-3 @endif">
            @foreach ($widgets as $widget)
                <div data-widget="{{ $widget }}" class="widget-container">
                    @livewire($widget)
                </div>
            @endforeach
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('dashboardSortable', () => ({
                    sortableInstance: null,

                    initSortable() {
                        const element = this.$el.querySelector('[data-sortable-widgets]');
                        if (!element) return;

                        this.sortableInstance = Sortable.create(element, {
                            animation: 200,
                            handle: '.widget-container',
                            draggable: '.widget-container',
                            ghostClass: 'opacity-30',
                            chosenClass: 'ring-2 ring-primary-500 shadow-lg',
                            dragClass: 'rotate-2 scale-105',
                            easing: 'cubic-bezier(1, 0, 0, 1)',
                            onStart: (evt) => {
                                evt.item.classList.add('cursor-grabbing');
                            },
                            onEnd: (evt) => {
                                evt.item.classList.remove('cursor-grabbing');

                                const order = Array.from(element.querySelectorAll(
                                        '[data-widget]'))
                                    .map(el => el.getAttribute('data-widget'));

                                // Send order to Livewire
                                @this.call('updateWidgetOrder', order);
                            }
                        });

                        // Add drag cursor to widgets
                        element.querySelectorAll('.widget-container').forEach(widget => {
                            widget.style.cursor = 'grab';
                            widget.classList.add('transition-all', 'duration-200');
                        });
                    },

                    destroy() {
                        if (this.sortableInstance) {
                            this.sortableInstance.destroy();
                        }
                    }
                }));
            });

            // Listen for refresh events
            document.addEventListener('livewire:init', () => {
                Livewire.on('refresh-widgets', () => {
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                });
            });
        </script>

        <style>
            .widget-container:active {
                cursor: grabbing !important;
            }

            .sortable-ghost {
                opacity: 0.3 !important;
            }

            .sortable-chosen {
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            }
        </style>
    @endpush
</x-filament-panels::page>
