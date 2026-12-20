<div
    class="page form-page form-page--wide"
    data-blog-form
    data-mode="{{ $mode }}"
    data-blog-id="{{ $blogId ?? '' }}"
>
    <section class="collection-hero" aria-labelledby="blog-form-heading">
        <div>
            <p class="eyebrow">Stories</p>
            <h1 class="collection-title" id="blog-form-heading">{{ $heading }}</h1>
            <p class="collection-subtitle">{{ $subtitle }}</p>
        </div>
    </section>

    <section class="form-card" aria-labelledby="blog-details-title">
        <header class="panel-head">
            <div class="panel-head__copy">
                <h2 class="panel-title" id="blog-details-title">Blog details</h2>
                <p class="panel-subtitle">Author, title, and body are required. Category, description, and tags are optional.</p>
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
            </x-ui.status-panel>
        </div>

        <form class="entity-form" data-blog-form-element novalidate>
            @include('blogs.partials.form')

            <div class="form-actions">
                <x-ui.button type="submit" icon="save" data-submit disabled>{{ $submitLabel }}</x-ui.button>
                <x-ui.button variant="ghost" :href="url('/blogs')">Cancel</x-ui.button>
            </div>
        </form>
    </section>
</div>
