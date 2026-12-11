<x-layout title="Notifications">
    <h1 class="text-2xl font-bold mb-4">Notifications</h1>

    @forelse ($notifications as $notification)
        <div class="card bg-base-100 shadow mb-3 {{ $notification->read_at ? '' : 'border-l-4 border-primary' }}">
            <div class="card-body py-4">
                <p>Your note has been published:
                    <a href="/notes/{{ $notification->data['note_id'] }}" class="link">
                        {{ $notification->data['description'] }}
                    </a>
                </p>
                <p class="text-sm opacity-60">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
        </div>
    @empty
        <div class="alert"><span>No notifications yet.</span></div>
    @endforelse
</x-layout>
