<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageRoutesTest extends TestCase
{
    public function test_root_redirects_to_users(): void
    {
        $this->get('/')->assertRedirect('/users');
    }

    public function test_users_page_renders_shell_and_rail(): void
    {
        $this->get('/users')
            ->assertOk()
            ->assertSee('data-page="users-index"', false)
            ->assertSee('Add user')
            ->assertSee('Search name or email')
            ->assertSee('All statuses')
            ->assertSee('href="'.url('/trash').'"', false);
    }

    public function test_user_form_pages_render(): void
    {
        $this->get('/users/new')
            ->assertOk()
            ->assertSee('data-page="user-form"', false)
            ->assertSee('data-mode="create"', false)
            ->assertSee('Save user');

        $this->get('/users/7/edit')
            ->assertOk()
            ->assertSee('data-mode="edit"', false)
            ->assertSee('data-user-id="7"', false)
            ->assertSee('Save changes');
    }

    public function test_blogs_page_renders_shell(): void
    {
        $this->get('/blogs')
            ->assertOk()
            ->assertSee('data-page="blogs-index"', false)
            ->assertSee('New blog')
            ->assertSee('All authors')
            ->assertSee('All categories');
    }

    public function test_blog_form_pages_render_editor_toolbar(): void
    {
        $this->get('/blogs/new')
            ->assertOk()
            ->assertSee('data-page="blog-form"', false)
            ->assertSee('data-mode="create"', false)
            ->assertSee('Publish blog')
            ->assertSee('ql-bold', false)
            ->assertSee('ql-undo', false)
            ->assertSee('ql-redo', false);

        $this->get('/blogs/3/edit')
            ->assertOk()
            ->assertSee('data-mode="edit"', false)
            ->assertSee('data-blog-id="3"', false)
            ->assertSee('Save changes');
    }

    public function test_blog_detail_and_trash_pages_render(): void
    {
        $this->get('/blogs/5')
            ->assertOk()
            ->assertSee('data-page="blog-detail"', false)
            ->assertSee('data-blog-id="5"', false)
            ->assertSee('Comment as');

        $this->get('/trash')
            ->assertOk()
            ->assertSee('data-page="trash"', false)
            ->assertSee('Delete forever');
    }

    public function test_unknown_page_returns_styled_404(): void
    {
        $this->get('/definitely-not-a-page')
            ->assertNotFound()
            ->assertSee('Page not found');
    }
}
