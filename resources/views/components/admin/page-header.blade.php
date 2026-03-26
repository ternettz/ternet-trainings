@props([
    'title',
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $title }}</h1>
        @if ($description)
            <p class="text-body-secondary mb-0">{{ $description }}</p>
        @endif
    </div>

    @if ($actionHref && $actionLabel)
        <a href="{{ $actionHref }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
