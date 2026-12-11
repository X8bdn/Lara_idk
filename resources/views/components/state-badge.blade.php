@props(['state'])

@php
    $class = match ($state) {
        'done' => 'badge-success',
        'in_progress' => 'badge-warning',
        default => 'badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$class]) }}>
    {{ str($state)->replace('_', ' ')->title() }}
</span>
