@extends('layouts.app')

@section('title', 'Blogs · ' . config('app.name', 'MyBlog'))
@section('page', 'blogs-index')

@section('content')
    <div class="page" data-blogs-index>
        <section class="collection-hero" aria-labelledby="blogs-title">
            <div>
                <p class="eyebrow">Stories</p>
                <h1 class="collection-title" id="blogs-title">Blogs</h1>
                <p class="collection-subtitle">Read, search, and manage published posts.</p>
            </div>
            <div class="collection-hero__actions">
                <x-ui.button icon="square-pen" :href="url('/blogs/new')">New blog</x-ui.button>
            </div>
        </section>

        <form class="filter-bar filter-bar--blogs" method="GET" action="{{ url('/blogs') }}" role="search" data-filter-form>
            <div class="filter-field filter-field--search">
                <label class="filter-field__label" for="blogs-q">Search</label>
                <div class="filter-search">
                    <i data-lucide="search" aria-hidden="true"></i>
                    <input
                        id="blogs-q"
                        class="filter-control"
                        type="search"
                        name="q"
                        maxlength="255"
                        placeholder="Search title"
                        value="{{ request('q') }}"
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-field__label" for="blogs-author">Author</label>
                <select id="blogs-author" class="filter-control" name="author_id" data-author-select>
                    <option value="">All authors</option>
                </select>
            </div>

            <div class="filter-field">
                <label class="filter-field__label" for="blogs-category">Category</label>
                <select id="blogs-category" class="filter-control" name="category_id" data-category-select>
                    <option value="">All categories</option>
                </select>
            </div>

            <div class="filter-actions">
                <x-ui.button type="submit" icon="filter">Filter</x-ui.button>
                <a class="filter-reset" href="{{ url('/blogs') }}">Reset</a>
            </div>
        </form>

        <div class="active-filters" data-tag-filter hidden></div>

        <section class="collection-panel" aria-labelledby="blogs-list-title" aria-busy="true" data-panel>
            <header class="panel-head">
                <div class="panel-head__copy">
                    <h2 class="panel-title" id="blogs-list-title">All blogs</h2>
                    <p class="panel-subtitle">Newest posts first.</p>
                </div>
                <span class="panel-count" data-count aria-live="polite">Loading</span>
            </header>

            <div class="page-loading" data-loading role="status" aria-live="polite">
                <span class="sr-only">Loading blogs</span>
                <div class="skeleton-cards" aria-hidden="true">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="skeleton-card">
                            <span class="skeleton-bar skeleton-bar--pill"></span>
                            <span class="skeleton-bar skeleton-bar--title"></span>
                            <span class="skeleton-bar skeleton-bar--short"></span>
                            <span class="skeleton-bar skeleton-bar--tiny"></span>
                        </div>
                    @endfor
                </div>
            </div>

            <div data-empty hidden>
                <x-ui.empty-state
                    icon="newspaper"
                    title="No blogs yet"
                    description="Published posts will appear here. Write the first one to get started."
                >
                    <x-ui.button icon="square-pen" data-empty-default :href="url('/blogs/new')">New blog</x-ui.button>
                    <x-ui.button variant="secondary" icon="rotate-ccw" data-empty-filtered :href="url('/blogs')" hidden>Reset filters</x-ui.button>
                    <x-ui.button variant="secondary" icon="arrow-left" data-empty-page :href="url('/blogs')" hidden>Go to first page</x-ui.button>
                </x-ui.empty-state>
            </div>

            <div class="collection-status" data-status hidden>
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

            <div data-list hidden>
                <div class="blog-grid" data-cards></div>
            </div>

            <nav class="pagination-bar" aria-label="Blogs pagination" data-pagination-bar hidden>
                <span class="pagination-summary" data-pagination-summary></span>
                <div class="pagination" data-pagination></div>
            </nav>
        </section>

        <template id="blog-card-template">
            <article class="blog-card">
                <div class="blog-card__head" data-category-wrap hidden>
                    <span class="badge badge--category" data-field="category"></span>
                </div>
                <h3 class="blog-card__title">
                    <a data-title-link href="#"></a>
                </h3>
                <p class="blog-card__desc" data-field="description"></p>
                <div class="blog-card__foot">
                    <div class="blog-card__byline">
                        <span class="blog-card__author" data-field="author"></span>
                        <span class="blog-card__date" data-field="date"></span>
                    </div>
                    <div class="row-actions">
                        <a class="text-action" data-edit-link>Edit</a>
                        <button type="button" class="text-action text-action--danger" data-delete-link>Delete</button>
                    </div>
                </div>
            </article>
        </template>
    </div>
@endsection
