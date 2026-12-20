@props([
    'tone' => 'danger',
    'code' => 'Error',
    'status' => 502,
    'title' => 'Something went wrong',
    'message' => 'The MyBlog service gave an unexpected reply. Please try again.',
])

<div
    class="status-panel"
    data-status-panel
    data-tone="{{ $tone }}"
    role="alert"
    aria-live="assertive"
    aria-atomic="true"
>
    <div class="status-panel__hero" aria-hidden="true">
        <span class="status-panel__number" data-status-number @if ($status === null) hidden @endif>{{ $status }}</span>
        <span class="status-panel__icon">
            <i data-lucide="alert-circle"></i>
        </span>
    </div>

    <div class="status-panel__body">
        <span class="status-panel__badge" data-status-code>{{ $code }}</span>
        <h3 class="status-panel__title" data-status-title>{{ $title }}</h3>
        <p class="status-panel__message" data-status-message>{{ $message }}</p>

        @if (! $slot->isEmpty())
            <div class="status-panel__actions">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
