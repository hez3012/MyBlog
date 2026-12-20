@extends('layouts.app')

@section('title', 'Trash · ' . config('app.name', 'MyBlog'))
@section('page', 'trash')

@section('content')
    <div class="page trash-page" data-trash-index>
        <section class="collection-hero" aria-labelledby="trash-title">
            <div>
                <p class="eyebrow">Recovery</p>
                <h1 class="collection-title" id="trash-title">Trash</h1>
                <p class="collection-subtitle">Restore deleted items or remove them for good.</p>
            </div>
        </section>

        <section class="collection-panel" aria-labelledby="trash-users-title" aria-busy="true" data-users-panel>
            <header class="panel-head">
                <div class="panel-head__copy">
                    <h2 class="panel-title" id="trash-users-title">Users</h2>
                    <p class="panel-subtitle">Deleted users. Restore them or delete them forever.</p>
                </div>
                <span class="panel-count" data-users-count aria-live="polite">Loading</span>
            </header>

            <div class="page-loading" data-users-loading role="status" aria-live="polite">
                <span class="sr-only">Loading deleted users</span>
                <div class="skeleton-list" aria-hidden="true">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="skeleton-row" style="grid-template-columns: 1fr 140px;">
                            <span class="skeleton-bar skeleton-bar--title"></span>
                            <span class="skeleton-bar skeleton-bar--action"></span>
                        </div>
                    @endfor
                </div>
            </div>

            <p class="trash-empty" data-users-empty hidden>No users in Trash.</p>

            <div class="collection-status" data-users-status hidden>
                <x-ui.status-panel
                    tone="danger"
                    code="Error 502"
                    status="502"
                    title="Deleted users unavailable"
                    message="The deleted users could not be loaded. Please try again."
                >
                    <x-ui.button variant="secondary" icon="refresh-cw" data-users-retry>Try Again</x-ui.button>
                </x-ui.status-panel>
            </div>

            <div class="trash-list" data-users-list hidden></div>
        </section>

        <section class="collection-panel" aria-labelledby="trash-blogs-title" aria-busy="true" data-blogs-panel>
            <header class="panel-head">
                <div class="panel-head__copy">
                    <h2 class="panel-title" id="trash-blogs-title">Blogs</h2>
                    <p class="panel-subtitle">Deleted blogs keep their author name, even when the author is also in Trash.</p>
                </div>
                <span class="panel-count" data-blogs-count aria-live="polite">Loading</span>
            </header>

            <div class="page-loading" data-blogs-loading role="status" aria-live="polite">
                <span class="sr-only">Loading deleted blogs</span>
                <div class="skeleton-list" aria-hidden="true">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="skeleton-row" style="grid-template-columns: 1fr 140px;">
                            <span class="skeleton-bar skeleton-bar--title"></span>
                            <span class="skeleton-bar skeleton-bar--action"></span>
                        </div>
                    @endfor
                </div>
            </div>

            <p class="trash-empty" data-blogs-empty hidden>No blogs in Trash.</p>

            <div class="collection-status" data-blogs-status hidden>
                <x-ui.status-panel
                    tone="danger"
                    code="Error 502"
                    status="502"
                    title="Deleted blogs unavailable"
                    message="The deleted blogs could not be loaded. Please try again."
                >
                    <x-ui.button variant="secondary" icon="refresh-cw" data-blogs-retry>Try Again</x-ui.button>
                </x-ui.status-panel>
            </div>

            <div class="trash-list" data-blogs-list hidden></div>
        </section>

        <template id="trash-user-template">
            <div class="trash-item">
                <div class="trash-item__main">
                    <span class="trash-item__title" data-field="name"></span>
                    <span class="trash-item__meta" data-field="deleted"></span>
                </div>
                <div class="trash-item__actions">
                    <button type="button" class="text-action" data-restore>Restore</button>
                    <button type="button" class="text-action text-action--danger" data-delete-forever>Delete forever</button>
                </div>
            </div>
        </template>

        <template id="trash-blog-template">
            <div class="trash-item">
                <div class="trash-item__main">
                    <span class="trash-item__title" data-field="title"></span>
                    <span class="trash-item__meta" data-field="deleted"></span>
                </div>
                <div class="trash-item__actions">
                    <button type="button" class="text-action" data-restore>Restore</button>
                    <button type="button" class="text-action text-action--danger" data-delete-forever>Delete forever</button>
                </div>
            </div>
        </template>
    </div>
@endsection
