@props(['widget'])

<div 
    data-widget="{{ $widget }}"
    class="filament-widgets-widget-wrapper"
    {{ $attributes }}
>
    {{ $slot }}
</div>


