<x-layout title="My notes">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">My notes</h1>
        <a href="/notes/create" class="btn btn-primary">New note</a>
    </div>

    @forelse ($notes as $note)
        <div class="card bg-base-100 shadow mb-3">
            <div class="card-body">
                <p class="note-text">{{ str($note->description)->limit(160) }}</p>

                <div class="card-actions items-center justify-between">
                    <x-state-badge :state="$note->state" />

                    <div class="flex gap-2">
                        @can('view', $note)
                            <a href="/notes/{{ $note->id }}" class="btn btn-sm">View</a>
                        @endcan
                        @can('update', $note)
                            <a href="/notes/{{ $note->id }}/edit" class="btn btn-sm btn-outline">Edit</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert">
            <span>You have no notes yet. <a href="/notes/create" class="link">Create the first one.</a></span>
        </div>
    @endforelse
</x-layout>
