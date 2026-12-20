<div
    class="page form-page"
    data-user-form
    data-mode="{{ $mode }}"
    data-user-id="{{ $userId ?? '' }}"
>
    <section class="collection-hero" aria-labelledby="user-form-heading">
        <div>
            <p class="eyebrow">People</p>
            <h1 class="collection-title" id="user-form-heading">{{ $heading }}</h1>
            <p class="collection-subtitle">{{ $subtitle }}</p>
        </div>
    </section>

    <section class="form-card" aria-labelledby="user-details-title">
        <header class="panel-head">
            <div class="panel-head__copy">
                <h2 class="panel-title" id="user-details-title">User details</h2>
                <p class="panel-subtitle">Name and email are required. Status is optional.</p>
            </div>
        </header>

        <div class="form-status" data-form-status hidden>
            <x-ui.status-panel
                tone="warning"
                code="Error 400"
                status="400"
                title="Check your input"
                message="Please review the highlighted fields and try again."
            />
        </div>

        <div class="form-status" data-load-status hidden>
            <x-ui.status-panel
                tone="danger"
                code="Error 502"
                status="502"
                title="MyBlog service unavailable"
                message="The MyBlog API did not respond. Make sure the Spring Boot service is running on port 8080, then try again."
            >
                <x-ui.button variant="secondary" icon="refresh-cw" data-retry>Try Again</x-ui.button>
                <x-ui.button variant="ghost" :href="url('/users')">Back to users</x-ui.button>
            </x-ui.status-panel>
        </div>

        <form class="entity-form" data-user-form-element novalidate>
            @include('users.partials.form')

            <div class="form-actions">
                <x-ui.button type="submit" icon="save" data-submit>{{ $submitLabel }}</x-ui.button>
                <x-ui.button variant="ghost" :href="url('/users')">Cancel</x-ui.button>
            </div>
        </form>
    </section>
</div>
