@props([
    'href',
    'icon',
    'label',
    'variant' => 'outline-primary',
])

<a href="{{ $href }}" class="btn btn-sm btn-{{ $variant }}" title="{{ $label }}" aria-label="{{ $label }}">
    <i class="bi bi-{{ $icon }}"></i>
</a>
