@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white border border-slate-200 text-slate-800 rounded-xl py-2.5 px-4 text-sm placeholder-slate-400 focus:border-red-600 focus:ring-red-600 transition-all shadow-sm']) }}>
