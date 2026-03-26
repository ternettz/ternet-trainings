@props([
    'paginator',
])

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                {{ $head }}
            </thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $paginator->links() }}
</div>
