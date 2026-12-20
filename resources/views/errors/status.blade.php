<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07100A">
    <meta name="color-scheme" content="dark">
    <meta name="robots" content="noindex">
    <title>@yield('code') · {{ config('app.name', 'MyBlog') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/myblog-mark.svg') }}">
    <link
        rel="preload"
        href="{{ asset('fonts/manrope-latin-wght-normal.woff2') }}"
        as="font"
        type="font/woff2"
        crossorigin
    >
    @vite('resources/css/app.css')
</head>
<body class="status-body">
    <main class="status-screen">
        <a class="status-brand" href="{{ url('/users') }}">
            <img src="{{ asset('images/myblog-mark.svg') }}" alt="" width="34" height="34" class="status-brand__mark">
            <span>{{ config('app.name', 'MyBlog') }}</span>
        </a>

        <div class="status-panel" data-tone="@yield('tone', 'danger')">
            <div class="status-panel__hero" aria-hidden="true">
                <span class="status-panel__number">@yield('code')</span>
            </div>

            <div class="status-panel__body">
                <span class="status-panel__badge">Error @yield('code')</span>
                <h1 class="status-panel__title">@yield('title')</h1>
                <p class="status-panel__message">@yield('message')</p>

                <div class="status-panel__actions">
                    <a class="button button--primary" href="{{ url('/users') }}">Back to Users</a>
                    <a class="button button--ghost" href="{{ url('/blogs') }}">Back to Blogs</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
