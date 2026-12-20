@extends('layouts.app')

@section('title', 'Blog · ' . config('app.name', 'MyBlog'))
@section('page', 'blog-detail')

@section('content')
    <div class="page" data-blog-detail data-blog-id="{{ $blogId }}">
        <section class="collection-panel" aria-labelledby="blog-title" aria-busy="true" data-blog-panel>
            <div class="page-loading" data-blog-loading role="status" aria-live="polite">
                <span class="sr-only">Loading blog</span>
                <div class="skeleton-list" aria-hidden="true">
                    <span class="skeleton-bar skeleton-bar--pill"></span>
                    <span class="skeleton-bar skeleton-bar--title" style="width: 62%; height: 20px;"></span>
                    <span class="skeleton-bar skeleton-bar--short"></span>
                    <span class="skeleton-bar"></span>
                    <span class="skeleton-bar" style="width: 88%;"></span>
                    <span class="skeleton-bar skeleton-bar--short"></span>
                </div>
            </div>

            <div class="collection-status" data-blog-status hidden>
                <x-ui.status-panel
                    tone="danger"
                    code="Error 502"
                    status="502"
                    title="MyBlog service unavailable"
                    message="The MyBlog API did not respond. Make sure the Spring Boot service is running on port 8080, then try again."
                >
                    <x-ui.button variant="secondary" icon="refresh-cw" data-retry>Try Again</x-ui.button>
                    <x-ui.button variant="ghost" :href="url('/blogs')">Back to blogs</x-ui.button>
                </x-ui.status-panel>
            </div>

            <article class="blog-article" data-blog-article hidden>
                <h1 class="blog-article__title" id="blog-title" data-blog-title></h1>
                <div class="blog-meta">
                    <span class="blog-meta__item">
                        <span class="blog-meta__author" data-blog-author></span>
                    </span>
                    <span class="badge badge--category" data-blog-category hidden></span>
                    <span class="blog-meta__item" data-blog-date></span>
                </div>
                <div class="tag-list" data-blog-tags style="margin-top: 0.7rem;"></div>
                <div class="blog-prose" data-blog-body></div>
            </article>
        </section>

        <section class="comments-section" aria-labelledby="comments-heading" data-comments-section hidden>
            <div class="comments-panel">
                <header class="panel-head">
                    <div class="panel-head__copy">
                        <h2 class="panel-title" id="comments-heading" data-comments-heading>Comments (0)</h2>
                        <p class="panel-subtitle">Newest comments first.</p>
                    </div>
                </header>

                <div class="page-loading" data-comments-loading role="status" aria-live="polite">
                    <span class="sr-only">Loading comments</span>
                    <div class="skeleton-list" aria-hidden="true">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="skeleton-row" style="grid-template-columns: 1fr;">
                                <span class="skeleton-bar skeleton-bar--short"></span>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="comments-status" data-comments-status hidden>
                    <x-ui.status-panel
                        tone="danger"
                        code="Error 502"
                        status="502"
                        title="Comments unavailable"
                        message="The comments could not be loaded. Please try again."
                    >
                        <x-ui.button variant="secondary" icon="refresh-cw" data-comments-retry>Try Again</x-ui.button>
                    </x-ui.status-panel>
                </div>

                <div class="comments-list" data-comments-list hidden></div>
                <p class="comments-empty" data-comments-empty hidden>No comments yet. Be the first to comment.</p>
            </div>

            <div class="comment-form-card">
                <header class="panel-head">
                    <div class="panel-head__copy">
                        <h2 class="panel-title">Add a comment</h2>
                        <p class="panel-subtitle">There is no login yet — choose who is commenting.</p>
                    </div>
                </header>

                <div class="form-status" data-comment-form-status hidden>
                    <x-ui.status-panel
                        tone="warning"
                        code="Error 400"
                        status="400"
                        title="Check your input"
                        message="Please review the highlighted fields and try again."
                    />
                </div>

                <form class="comment-form" data-comment-form novalidate>
                    <div class="comment-form__grid">
                        <div class="field">
                            <label class="field__label" for="comment-user">Comment as</label>
                            <select
                                id="comment-user"
                                name="userId"
                                class="field__input"
                                data-field-input="userId"
                                aria-describedby="comment-user-hint field-error-userId"
                            >
                                <option value="">Select user</option>
                            </select>
                            <p class="field__hint" id="comment-user-hint">Required. Only active users are listed.</p>
                            <p class="field__error" id="field-error-userId" data-field-error="userId" hidden></p>
                        </div>

                        <div class="field">
                            <label class="field__label" for="comment-body">Comment</label>
                            <textarea
                                id="comment-body"
                                name="body"
                                class="field__input field__textarea"
                                maxlength="1000"
                                placeholder="Write your comment…"
                                data-field-input="body"
                                aria-describedby="comment-body-hint field-error-body"
                            ></textarea>
                            <div class="field__meta" id="comment-body-hint">
                                <span class="field__hint">Required. Up to 1000 characters.</span>
                                <span class="char-counter" data-char-counter aria-live="polite">0 / 1000</span>
                            </div>
                            <p class="field__error" id="field-error-body" data-field-error="body" hidden></p>
                        </div>
                    </div>

                    <div class="form-actions">
                        <x-ui.button type="submit" icon="message-square-plus" data-submit>Post comment</x-ui.button>
                        <x-ui.button variant="secondary" icon="arrow-left" :href="url('/blogs')">Go back</x-ui.button>
                    </div>
                </form>
            </div>
        </section>

        <template id="comment-item-template">
            <article class="comment-item">
                <div class="comment-item__head">
                    <div class="comment-item__who">
                        <span class="comment-item__name" data-field="name"></span>
                        <time class="comment-item__time" data-field="time"></time>
                    </div>
                    <button type="button" class="text-action text-action--danger" data-delete-comment>Delete</button>
                </div>
                <p class="comment-item__body" data-field="body"></p>
            </article>
        </template>
    </div>
@endsection
