<x-layout title="Log in">
    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <h1 class="card-title text-2xl">Log in</h1>

            <form method="POST" action="/login" class="space-y-3">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Email</legend>
                    <input type="email" name="email" value="{{ old('email') }}" class="input w-full" required>
                    <x-error name="email" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Password</legend>
                    <input type="password" name="password" class="input w-full" required>
                    <x-error name="password" />
                </fieldset>

                <button type="submit" class="btn btn-primary">Log in</button>
            </form>
        </div>
    </div>
</x-layout>
