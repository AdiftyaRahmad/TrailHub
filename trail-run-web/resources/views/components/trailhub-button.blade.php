@props([
    'variant' => 'primary', // primary (emerald #059669), secondary (forest green #164a3a), outline, ghost
    'size' => 'md',
    'type' => 'button',
])

@php
    $baseClasses = "inline-flex items-center justify-center font-bold tracking-wide rounded-xl transition-all duration-200 shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2";
    
    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3.5 text-base',
    ][$size] ?? 'px-5 py-2.5 text-sm';

    $variantClasses = [
        'primary' => 'bg-[#059669] hover:bg-[#047857] text-white focus:ring-[#10b981] hover:shadow-lg',
        'secondary' => 'bg-[#164a3a] hover:bg-[#003325] text-white focus:ring-[#164a3a] hover:shadow-lg',
        'outline' => 'border-2 border-[#164a3a] text-[#164a3a] hover:bg-[#164a3a] hover:text-white focus:ring-[#164a3a]',
        'ghost' => 'text-[#164a3a] hover:bg-emerald-50 focus:ring-emerald-500 shadow-none',
    ][$variant] ?? 'bg-[#059669] text-white';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
    {{ $slot }}
</button>
