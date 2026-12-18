@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full ps-3.5 pe-4 py-2.5 rounded-xl border-l-4 border-[#164a3a] text-start text-sm font-bold text-[#164a3a] bg-[#e5f0eb]/70 focus:outline-none transition-all duration-200'
            : 'flex items-center w-full ps-3.5 pe-4 py-2.5 rounded-xl border-l-4 border-transparent text-start text-sm font-semibold text-[#404944] hover:text-[#164a3a] hover:bg-[#f0f3ff] hover:border-[#9dd1bc] focus:outline-none transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
