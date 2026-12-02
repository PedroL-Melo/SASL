@props(['variant' => 'neutral'])

@php
  $styles = [
    'success' => ['wrap' => 'bg-green-50 text-green-800 border-green-200', 'dot' => 'bg-green-700'],
    'warning' => ['wrap' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-600'],
    'danger' => ['wrap' => 'bg-red-50 text-red-800 border-red-200', 'dot' => 'bg-red-700'],
    'info' => ['wrap' => 'bg-slate-100 text-slate-800 border-slate-300', 'dot' => 'bg-slate-600'],
    'neutral' => ['wrap' => 'bg-slate-50 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'],
  ];
  $chosen = $styles[$variant] ?? $styles['neutral'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border text-xs font-medium ' . $chosen['wrap']]) }}>
  <span class="w-1.5 h-1.5 rounded-full {{ $chosen['dot'] }}" aria-hidden="true"></span>
  {{ $slot }}
</span>
