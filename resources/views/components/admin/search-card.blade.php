@props([
    'action',
    'label',
    'name' => 'search',
    'id' => 'search',
    'value' => '',
    'placeholder' => '',
])

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ $action }}" class="row g-2 align-items-end">
            <div class="col-md-10">
                <label for="{{ $id }}" class="form-label">{{ $label }}</label>
                <input
                    type="text"
                    class="form-control"
                    id="{{ $id }}"
                    name="{{ $name }}"
                    value="{{ $value }}"
                    placeholder="{{ $placeholder }}"
                >
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Search</button>
            </div>
        </form>
    </div>
</div>
