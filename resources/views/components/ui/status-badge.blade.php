@props(['status' => null])

@php
    $name = is_array($status) ? ($status['name'] ?? null) : $status;
    $key = is_string($name) ? strtolower($name) : '';
    $toneClass = match ($key) {
        'active' => 'badge--active',
        'inactive' => 'badge--inactive',
        default => 'badge--muted',
    };
@endphp

<span {{ $attributes->class(['badge', $toneClass]) }}>
    {{ $name ?: 'No status' }}
</span>
