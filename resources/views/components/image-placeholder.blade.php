@props([
    'variant' => 'landscape',
    'label' => 'Photo',
])

<div {{ $attributes->class(['img-placeholder', 'img-placeholder--'.$variant]) }} role="img" aria-label="{{ $label }}">
    <svg viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
    </svg>
    <span class="img-placeholder__label">{{ $label }}</span>
</div>