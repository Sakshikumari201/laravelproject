@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-slate-400 uppercase tracking-widest']) }}>
    {{ $value ?? $slot }}
</label>
