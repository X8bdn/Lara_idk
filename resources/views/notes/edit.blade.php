<x-layout title="Edit note">
    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <h1 class="card-title text-2xl">Edit note</h1>

            <form method="POST" action="/notes/{{ $note->id }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Description</legend>
                    <textarea name="description" rows="5" class="textarea w-full">{{ old('description', $note->description) }}</textarea>
                    <x-error name="description" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">State</legend>
                    <select name="state" class="select w-full">
                        @foreach (\App\Models\Note::STATES as $state)
                            <option value="{{ $state }}" @selected(old('state', $note->state) === $state)>
                                {{ str($state)->replace('_', ' ')->title() }}
                            </option>
                        @endforeach
                    </select>
                    <x-error name="state" />
                </fieldset>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="/notes/{{ $note->id }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
