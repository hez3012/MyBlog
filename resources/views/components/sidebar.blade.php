@props(['appName' => 'MyBlog'])

<aside class="rail" aria-label="Primary navigation" data-rail>
    <div class="rail__brand" aria-hidden="true" title="{{ $appName }}">
        <img src="{{ asset('images/myblog-mark.svg') }}" alt="" width="40" height="40">
    </div>

    <nav class="rail__nav" aria-label="MyBlog navigation">
        <a
            class="rail__item rail__item--link {{ request()->routeIs('users.*') ? 'rail__item--active' : '' }}"
            href="{{ url('/users') }}"
            aria-label="Users"
            aria-describedby="rail-tip-users"
            @if (request()->routeIs('users.*')) aria-current="page" @endif
            data-rail-item
        >
            <i data-lucide="users" aria-hidden="true"></i>
            <span class="rail__tooltip" id="rail-tip-users" role="tooltip">Users</span>
        </a>

        <a
            class="rail__item rail__item--link {{ request()->routeIs('blogs.index', 'blogs.show', 'blogs.edit') ? 'rail__item--active' : '' }}"
            href="{{ url('/blogs') }}"
            aria-label="Blogs"
            aria-describedby="rail-tip-blogs"
            @if (request()->routeIs('blogs.index', 'blogs.show', 'blogs.edit')) aria-current="page" @endif
            data-rail-item
        >
            <i data-lucide="newspaper" aria-hidden="true"></i>
            <span class="rail__tooltip" id="rail-tip-blogs" role="tooltip">Blogs</span>
        </a>

        <a
            class="rail__item rail__item--link {{ request()->routeIs('blogs.create') ? 'rail__item--active' : '' }}"
            href="{{ url('/blogs/new') }}"
            aria-label="New blog"
            aria-describedby="rail-tip-new-blog"
            @if (request()->routeIs('blogs.create')) aria-current="page" @endif
            data-rail-item
        >
            <i data-lucide="square-pen" aria-hidden="true"></i>
            <span class="rail__tooltip" id="rail-tip-new-blog" role="tooltip">New blog</span>
        </a>

        <a
            class="rail__item rail__item--link {{ request()->routeIs('trash.*') ? 'rail__item--active' : '' }}"
            href="{{ url('/trash') }}"
            aria-label="Trash"
            aria-describedby="rail-tip-trash"
            @if (request()->routeIs('trash.*')) aria-current="page" @endif
            data-rail-item
        >
            <i data-lucide="trash-2" aria-hidden="true"></i>
            <span class="rail__tooltip" id="rail-tip-trash" role="tooltip">Trash</span>
        </a>
    </nav>

    <div class="rail__status" aria-hidden="true">
        <span class="rail__dot"></span>
    </div>
</aside>
