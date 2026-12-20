@props(['status' => null])

@php
    $name = is_array($status) ? ($status['name'] ?? null) : $status;
    $isActive = is_string($name) && strcasecmp($name, 'Active') === 0;
@endphp

<span {{ $attributes->class(['badge', 'badge--active' => $isActive, 'badge--muted' => ! $isActive]) }}>
    {{ $name ?: 'No status' }}
</span>
