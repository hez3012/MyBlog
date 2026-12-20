@php($appName = config('app.name', 'MyBlog'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#07100A">
    <meta name="color-scheme" content="dark">
    <meta name="description" content="MyBlog, a focused workspace for managing users, blogs and comments.">
    <title>@yield('title', $appName)</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/myblog-mark.svg') }}">
    <link
        rel="preload"
        href="{{ asset('fonts/manrope-latin-wght-normal.woff2') }}"
        as="font"
        type="font/woff2"
        crossorigin
    >
    <link rel="preload" href="{{ asset('images/myblog-mark.svg') }}" as="image" type="image/svg+xml">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="@yield('page', '')">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <x-sidebar :app-name="$appName" />

    <div class="app-shell">
        <header class="app-bar">
            <div class="app-brand">
                <img
                    src="{{ asset('images/myblog-mark.svg') }}"
                    alt=""
                    width="40"
                    height="40"
                    class="app-brand__mark app-brand__logo"
                >
                <span class="app-brand__copy">
                    <span class="app-brand__name">{{ $appName }}</span>
                    <span class="app-brand__sub">User &amp; blog management</span>
                </span>
            </div>
        </header>

        <main id="main-content" class="app-main">
            @yield('content')
        </main>

        <x-ui.toast-region />
        <x-ui.confirm-dialog />
    </div>
</body>
</html>
