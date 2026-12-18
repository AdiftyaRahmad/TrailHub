<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-[#164a3a] border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-[#003325] focus:bg-[#003325] active:bg-[#002117] focus:outline-none focus:ring-2 focus:ring-[#10b981] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
