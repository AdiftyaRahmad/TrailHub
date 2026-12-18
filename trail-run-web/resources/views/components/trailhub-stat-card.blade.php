@props([
    'title',
    'value',
    'icon' => '📌',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl p-4 text-center shadow-md border border-gray-100 flex flex-col justify-center items-center hover:shadow-lg transition-shadow duration-200']) }}>
    <span class="text-2xl mb-1">{{ $icon }}</span>
    <span class="text-xs font-black text-[#164a3a] tracking-widest uppercase font-mono">{{ $title }}</span>
    <span class="text-sm font-extrabold text-gray-900 mt-1">{{ $value }}</span>
    @if($subtitle)
        <span class="text-[10px] text-gray-500 font-semibold mt-0.5">{{ $subtitle }}</span>
    @endif
</div>
