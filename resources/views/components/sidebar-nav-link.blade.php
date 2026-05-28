{{-- resources/views/components/sidebar-nav-link.blade.php --}}

@props([
    'active' => false,
    'href'   => '#',
])

@php

$base =
    'group flex items-center gap-3 px-3 py-2.5 rounded-2xl
     text-[14px] font-semibold transition-all duration-200';

$classes = $active
    ? $base . '
        bg-blue-600 text-white
        shadow-sm shadow-blue-200'
    : $base . '
        text-slate-500
        hover:bg-slate-100
        hover:text-slate-800';

$iconWrap = $active
    ? 'flex items-center justify-center
       w-9 h-9 rounded-xl
       bg-white/20 text-white
       flex-shrink-0'
    : 'flex items-center justify-center
       w-9 h-9 rounded-xl
       bg-slate-100 text-slate-500
       flex-shrink-0
       group-hover:bg-white
       group-hover:text-slate-700
       transition-all duration-200';

@endphp

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => $classes]) }}>

    {{-- ICON --}}
    @isset($icon)
        <span class="{{ $iconWrap }}">
            {{ $icon }}
        </span>
    @endisset

    {{-- LABEL --}}
    <span class="flex-1 truncate">
        {{ $slot }}
    </span>

    {{-- DEFAULT BADGE --}}
    @isset($badge)

        <span
            class="inline-flex items-center justify-center
                   min-w-[22px] h-[22px]
                   px-2 rounded-full
                   text-[10px] font-bold
                   transition-all duration-200

                   {{ $active
                        ? 'bg-white text-blue-600'
                        : 'bg-slate-200 text-slate-600 group-hover:bg-slate-300'
                   }}">

            {{ $badge }}

        </span>

    @endisset

    {{-- WARNING BADGE --}}
    @isset($badge_warning)

        <span
            class="inline-flex items-center justify-center
                   min-w-[22px] h-[22px]
                   px-2 rounded-full
                   text-[10px] font-bold
                   bg-orange-100 text-orange-600">

            {{ $badge_warning }}

        </span>

    @endisset

</a>