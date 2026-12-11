<x-layout title="Home">
    <div class="hero py-12">
        <div class="hero-content text-center">
            <div>
                <h1 class="text-4xl font-bold">Notes App</h1>
                <p class="py-4">A small Laravel application: write, edit and organise your private notes.</p>
                @guest
                    <a href="/register" class="btn btn-primary">Get started</a>
                    <a href="/login" class="btn btn-ghost">Log in</a>
                @endguest
                @auth
                    <a href="/notes" class="btn btn-primary">Go to my notes</a>
                @endauth
            </div>
        </div>
    </div>
</x-layout>
