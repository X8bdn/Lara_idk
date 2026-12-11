@props(['title' => 'Notes App'])
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Notes App</title>

    {{-- Lecture 3: Tailwind + daisyUI from a CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Lecture 6: the reset must come first so app.css can override it --}}
    @vite(['resources/scss/reset.scss', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen bg-base-200']) }}>
    <nav class="navbar bg-base-100 shadow-sm px-4">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">Notes App</a>
        </div>

        <div class="navbar-center gap-1">
            @auth
                <a href="/notes" class="btn btn-ghost btn-sm">Notes</a>
                <a href="/notes/create" class="btn btn-ghost btn-sm">New note</a>
            @endauth
            <a href="/about" class="btn btn-ghost btn-sm">About</a>
            @can('view-admin')
                <a href="/admin" class="btn btn-ghost btn-sm">Admin</a>
            @endcan
        </div>

        <div class="navbar-end gap-2">
            @guest
                <a href="/login" class="btn btn-sm btn-ghost">Log in</a>
                <a href="/register" class="btn btn-sm btn-primary">Register</a>
            @endguest

            @auth
                @php($unread = auth()->user()->unreadNotifications()->count())
                <a href="/notifications" class="btn btn-sm btn-ghost">
                    Notifications
                    @if ($unread > 0)
                        <span class="badge badge-secondary badge-sm">{{ $unread }}</span>
                    @endif
                </a>
                <form method="POST" action="/logout">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline">Log out ({{ auth()->user()->name }})</button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="container mx-auto max-w-3xl p-6">
        @if (session('success'))
            <div role="alert" class="alert alert-success mb-4">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
