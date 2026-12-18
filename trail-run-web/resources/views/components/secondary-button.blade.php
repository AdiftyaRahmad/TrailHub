<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-[#b8d1c4] rounded-xl font-bold text-xs text-[#164a3a] uppercase tracking-widest shadow-xs hover:bg-[#ebf5ef] focus:outline-none focus:ring-2 focus:ring-[#10b981] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
