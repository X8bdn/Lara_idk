<x-layout title="Register">
    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <h1 class="card-title text-2xl">Create an account</h1>

            <form method="POST" action="/register" class="space-y-3">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Name</legend>
                    <input type="text" name="name" value="{{ old('name') }}" class="input w-full" required>
                    <x-error name="name" />
                </fieldset>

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

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Confirm password</legend>
                    <input type="password" name="password_confirmation" class="input w-full" required>
                </fieldset>

                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
</x-layout>
