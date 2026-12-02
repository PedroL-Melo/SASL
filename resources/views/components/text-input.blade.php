@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 text-slate-900 placeholder-slate-400 focus:border-green-800 focus:ring-green-800 rounded-lg text-sm']) }}>
