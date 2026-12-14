@props(['type', 'message'])

@php
    $colors = [
        'success' => 'bg-green-100 border-green-300 text-green-800',
        'error'   => 'bg-red-100 border-red-300 text-red-800',

    ];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    class="mb-4 flex items-center justify-between border px-4 py-3 rounded {{ $colors[$type] }}"
>
    <span>{{ $message }}</span>

    <button @click="show = false" class="font-bold px-2">
        ×
    </button>
</div>
