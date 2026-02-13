@php
    $state = (string) ($state ?? '');
    $badgeClass = match ($state) {
        'published' => 'text-bg-success',
        'approved' => 'text-bg-primary',
        'in_review', 'submitted' => 'text-bg-warning',
        'needs_revision' => 'text-bg-info',
        'rejected', 'withdrawn' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
@endphp

<span class="badge {{ $badgeClass }}">{{ $state !== '' ? str_replace('_', ' ', $state) : '-' }}</span>

