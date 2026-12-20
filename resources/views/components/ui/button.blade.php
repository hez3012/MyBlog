@props([
    'variant' => 'primary',
    'type' => 'button',
    'icon' => null,
    'href' => null,
])

@if ($href)
    <a {{ $attributes->class(['button', 'button--' . $variant])->merge(['href' => $href]) }}>
        @if ($icon)
            <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button {{ $attributes->class(['button', 'button--' . $variant])->merge(['type' => $type]) }}>
        @if ($icon)
            <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
