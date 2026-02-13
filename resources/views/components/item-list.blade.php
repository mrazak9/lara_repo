@if ($items->isEmpty())
    <div class="alert alert-secondary mb-0">Belum ada item yang sesuai.</div>
@else
    <div class="list-group mb-3">
        @foreach ($items as $item)
            <a href="{{ route('items.show', $item->slug) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1">{{ $item->title }}</h5>
                        <small class="text-muted">
                            {{ optional($item->issued_at)->format('Y') ?? '-' }}
                            | Unit: {{ $item->unit?->name ?? '-' }}
                        </small>
                        <div class="mt-1 small">
                            Author:
                            {{ $item->people->where('pivot.role', 'author')->pluck('name')->join(', ') ?: '-' }}
                        </div>
                    </div>
                    <span class="badge text-bg-light border">{{ $item->slug }}</span>
                </div>
            </a>
        @endforeach
    </div>

    {{ $items->links() }}
@endif
