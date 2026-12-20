@extends('layouts.app')

@section('title', 'Users · ' . config('app.name', 'MyBlog'))
@section('page', 'users-index')

@section('content')
    <div class="page" data-users-index>
        <section class="collection-hero" aria-labelledby="users-title">
            <div>
                <p class="eyebrow">People</p>
                <h1 class="collection-title" id="users-title">Users</h1>
                <p class="collection-subtitle">Manage the people who write and comment on MyBlog.</p>
            </div>
            <div class="collection-hero__actions">
                <x-ui.button icon="user-plus" :href="url('/users/new')">Add user</x-ui.button>
            </div>
        </section>

        <form class="filter-bar" method="GET" action="{{ url('/users') }}" role="search" data-filter-form>
            <div class="filter-field filter-field--search">
                <label class="filter-field__label" for="users-q">Search</label>
                <div class="filter-search">
                    <i data-lucide="search" aria-hidden="true"></i>
                    <input
                        id="users-q"
                        class="filter-control"
                        type="search"
                        name="q"
                        maxlength="255"
                        placeholder="Search name or email"
                        value="{{ request('q') }}"
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-field__label" for="users-status">Status</label>
                <select id="users-status" class="filter-control" name="status_id" data-status-select>
                    <option value="">All statuses</option>
                </select>
            </div>

            <div class="filter-actions">
                <x-ui.button type="submit" icon="filter">Filter</x-ui.button>
                <a class="filter-reset" href="{{ url('/users') }}">Reset</a>
            </div>
        </form>

        <section class="collection-panel" aria-labelledby="users-list-title" aria-busy="true" data-panel>
            <header class="panel-head">
                <div class="panel-head__copy">
                    <h2 class="panel-title" id="users-list-title">All users</h2>
                    <p class="panel-subtitle">Active accounts, searchable by name or email.</p>
                </div>
                <span class="panel-count" data-count aria-live="polite">Loading</span>
            </header>

            <div class="page-loading" data-loading role="status" aria-live="polite">
                <span class="sr-only">Loading users</span>
                <div class="skeleton-list" aria-hidden="true">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="skeleton-row">
                            <span class="skeleton-bar skeleton-bar--title"></span>
                            <span class="skeleton-bar skeleton-bar--short"></span>
                            <span class="skeleton-bar skeleton-bar--pill"></span>
                            <span class="skeleton-bar skeleton-bar--tiny"></span>
                            <span class="skeleton-bar skeleton-bar--action"></span>
                        </div>
                    @endfor
                </div>
            </div>

            <div data-empty hidden>
                <x-ui.empty-state
                    icon="users"
                    title="No users found"
                    description="Add your first user to get started."
                >
                    <x-ui.button icon="user-plus" data-empty-default :href="url('/users/new')">Add user</x-ui.button>
                    <x-ui.button variant="secondary" icon="rotate-ccw" data-empty-filtered :href="url('/users')" hidden>Reset filters</x-ui.button>
                    <x-ui.button variant="secondary" icon="arrow-left" data-empty-page :href="url('/users')" hidden>Go to first page</x-ui.button>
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
                <div class="users-table-wrap" role="region" aria-label="Users table" tabindex="0">
                    <table class="users-table">
                        <caption class="sr-only">All users</caption>
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Status</th>
                                <th scope="col">Blogs</th>
                                <th scope="col" class="col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-tbody></tbody>
                    </table>
                </div>

                <div class="users-cards" data-cards></div>
            </div>

            <nav class="pagination-bar" aria-label="Users pagination" data-pagination-bar hidden>
                <span class="pagination-summary" data-pagination-summary></span>
                <div class="pagination" data-pagination></div>
            </nav>
        </section>

        <template id="user-row-template">
            <tr>
                <td class="cell-name" data-field="name"></td>
                <td class="cell-email" data-field="email"></td>
                <td><span class="badge" data-field="status"></span></td>
                <td class="cell-blogs" data-field="blogs"></td>
                <td class="cell-actions">
                    <div class="row-actions">
                        <a class="icon-action" data-edit-link data-tooltip="Edit" aria-label="Edit user">
                            <i data-lucide="pen-line" aria-hidden="true"></i>
                        </a>
                        <button type="button" class="icon-action icon-action--danger" data-delete-link data-tooltip="Delete" aria-label="Delete user">
                            <i data-lucide="trash-2" aria-hidden="true"></i>
                        </button>
                    </div>
                </td>
            </tr>
        </template>

        <template id="user-card-template">
            <article class="user-card">
                <div class="user-card__head">
                    <span class="user-card__name" data-field="name"></span>
                    <span class="badge" data-field="status"></span>
                </div>
                <span class="user-card__email" data-field="email"></span>
                <div class="user-card__meta">
                    <span class="user-card__blogs" data-field="blogs"></span>
                    <div class="row-actions">
                        <a class="icon-action" data-edit-link data-tooltip="Edit" aria-label="Edit user">
                            <i data-lucide="pen-line" aria-hidden="true"></i>
                        </a>
                        <button type="button" class="icon-action icon-action--danger" data-delete-link data-tooltip="Delete" aria-label="Delete user">
                            <i data-lucide="trash-2" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </article>
        </template>
    </div>
@endsection
