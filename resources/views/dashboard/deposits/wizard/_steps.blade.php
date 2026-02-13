@php
    $steps = [
        1 => 'Basic Metadata',
        2 => 'People',
        3 => 'Subjects & Keywords',
        4 => 'Upload Files',
        5 => 'Review & Submit',
    ];
@endphp

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-2">
            @foreach($steps as $number => $label)
                <span class="badge {{ $currentStep === $number ? 'text-bg-primary' : 'text-bg-light border' }}">
                    Step {{ $number }}: {{ $label }}
                </span>
            @endforeach
        </div>
    </div>
</div>

