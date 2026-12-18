@props([
    'type' => 'category', // category, status-open, status-full, info
])

@php
    $typeClasses = [
        'category' => 'bg-[#e5f0eb] text-[#164a3a] border border-[#c0c9c3] font-semibold text-xs px-2.5 py-1 rounded-lg',
        'status-open' => 'bg-[#164a3a] text-white font-bold text-xs px-3 py-1 rounded-full shadow-sm',
        'status-full' => 'bg-gray-500 text-white font-bold text-xs px-3 py-1 rounded-full shadow-sm',
        'info' => 'bg-emerald-100 text-emerald-900 font-bold text-xs px-3 py-1 rounded-full',
    ][$type] ?? 'bg-[#e5f0eb] text-[#164a3a] font-semibold text-xs px-2.5 py-1 rounded-lg';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 $typeClasses"]) }}>
    {{ $slot }}
</span>
