@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#b8d1c4] focus:border-[#164a3a] focus:ring-[#9dd1bc] rounded-xl shadow-xs']) }}>
