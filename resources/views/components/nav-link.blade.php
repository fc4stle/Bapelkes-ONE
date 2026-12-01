@props(['active' => false])

<a {{ $attributes->merge(['class' => ($active ? 'relative inline-flex items-center h-10 px-3 whitespace-nowrap leading-none text-sm rounded-full border border-white/35 bg-white/20 font-medium transition-colors text-white' : 'relative inline-flex items-center h-10 px-3 whitespace-nowrap leading-none text-sm rounded-full border border-transparent font-medium transition-colors text-white/90 hover:bg-white/10') . ' ' . ($attributes->get('class') ?? '')]) }}
    @if ($active)
        x-transition
    @endif
>
    {{ $slot }}
    @if (!$active)
        <span class="absolute bottom-0 left-3 h-0.5 w-0 bg-[var(--color-primary)] transition-all duration-300" style="pointer-events: none;" data-nav-underline></span>
    @endif
</a>
