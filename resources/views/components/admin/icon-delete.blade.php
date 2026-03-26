@props([
    'action',
    'label',
    'confirm',
])

<form method="POST" action="{{ $action }}" class="d-inline">
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="btn btn-sm btn-outline-danger"
        title="{{ $label }}"
        aria-label="{{ $label }}"
        onclick="return confirm('{{ $confirm }}')"
    >
        <i class="bi bi-trash"></i>
    </button>
</form>
