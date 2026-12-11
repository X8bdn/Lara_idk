<x-layout title="Note">
    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <h1 class="card-title text-2xl">Note #{{ $note->id }}</h1>
                <x-state-badge :state="$note->state" />
            </div>

            <p class="note-text my-4">{{ $note->description }}</p>

            <p class="text-sm opacity-60">
                By {{ $note->user->name }} &middot; created {{ $note->created_at->diffForHumans() }}
            </p>

            <div class="card-actions mt-4">
                <a href="/notes" class="btn btn-ghost">Back</a>

                @can('update', $note)
                    <a href="/notes/{{ $note->id }}/edit" class="btn btn-outline">Edit</a>
                @endcan

                @can('delete', $note)
                    <form method="POST" action="/notes/{{ $note->id }}"
                          onsubmit="return confirm('Delete this note?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error btn-outline">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-layout>
