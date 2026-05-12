@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-800 border-slate-700 text-white focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm']) }}>
