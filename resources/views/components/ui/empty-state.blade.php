@props([
    'icon' => 'inbox',
    'title' => 'Nothing here yet',
    'description' => 'Items will appear here once they are added.',
])

<div class="empty-state" role="status" aria-live="polite">
    <span class="empty-state__icon" aria-hidden="true">
        <i data-lucide="{{ $icon }}"></i>
    </span>
    <h3 class="empty-state__title">{{ $title }}</h3>
    <p class="empty-state__description">{{ $description }}</p>

    @if (! $slot->isEmpty())
        <div class="empty-state__actions">
            {{ $slot }}
        </div>
    @endif
</div>
