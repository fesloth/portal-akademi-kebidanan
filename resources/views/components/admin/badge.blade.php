@props(['variant' => null])
@php
    $variants = [
        'published' => 'badge-published',
        'draft' => 'badge-draft',
        'neutral' => 'badge-neutral',
        'success' => 'badge-success',
        'priority' => 'badge-priority',
    ];
    $variantClass = $variant && isset($variants[$variant]) ? $variants[$variant] : '';
@endphp
<span {{ $attributes->class(['admin-badge', $variantClass]) }}>{{ $slot }}</span>
