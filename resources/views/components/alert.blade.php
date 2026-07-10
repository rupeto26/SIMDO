@props(['type' => 'info', 'dismissible' => true])

@php
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'danger' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
    ][$type] ?? 'alert-info';
@endphp

<div {{ $attributes->merge(['class' => "alert {$classes}".($dismissible ? ' alert-dismissible fade show' : '')]) }}>
    {{ $slot }}
    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    @endif
</div>
