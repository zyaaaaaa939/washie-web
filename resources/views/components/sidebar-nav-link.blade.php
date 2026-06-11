@props(['active' => false, 'href' => '#'])

@php
$classes = $active
    ? 'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold text-white bg-[#7DA4FF]'
    : 'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-white/60 hover:text-white hover:bg-white/[.06] transition-all duration-200';

$iconClass = $active
    ? 'flex-shrink-0 w-8 h-8 rounded-lg bg-white/20 text-white flex items-center justify-center'
    : 'flex-shrink-0 w-8 h-8 rounded-lg bg-white/[.05] text-white/40 flex items-center justify-center group-hover:text-white/70 group-hover:bg-white/[.08] transition-all duration-200';
@endphp

<a href="{{ $href }}" class="{{ $classes }}">
    @isset($icon)<span class="{{ $iconClass }}">{{ $icon }}</span>@endisset
    <span class="flex-1">{{ $slot }}</span>
    @isset($badge)<span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $active ? 'bg-white/20 text-white' : 'bg-white/10 text-white/50' }}">{{ $badge }}</span>@endisset
</a>
