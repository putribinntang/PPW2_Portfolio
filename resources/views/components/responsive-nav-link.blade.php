@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-slate-900 bg-slate-50 py-2 ps-3 pe-4 text-start text-base font-medium text-slate-950 focus:outline-none focus:text-slate-950 focus:bg-slate-100 focus:border-slate-700 transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-slate-600 hover:text-slate-950 hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:text-slate-950 focus:bg-slate-50 focus:border-slate-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
