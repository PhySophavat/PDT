@props([
    'iconSvg' => '',
    'title' => '',
    'desc' => '',
    'link' => null,
    'bg' => 'bg-slate-100',
    'fg' => 'text-slate-600',
    'delay' => 0,
])
@php($clickable = filled($link))
<div class="feature-card group relative flex h-full flex-col rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 shadow-sm transition-all duration-300 ease-out {{ $clickable ? 'cursor-pointer hover:-translate-y-1 hover:shadow-xl hover:border-slate-300' : 'cursor-default hover:shadow-md' }}">
    <div class="feature-card-reveal" style="transition-delay: {{ $delay }}ms">
        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl {{ $bg }} {{ $fg }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">{!! $iconSvg !!}</svg>
        </div>
        <h3 class="mb-1.5 text-base font-bold leading-snug text-slate-900">{{ $title }}</h3>
        <p class="text-sm leading-relaxed text-slate-500">{{ $desc }}</p>
    </div>
    @if($clickable)
        <a href="{{ $link }}" class="absolute inset-0 rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0f2d59]/60 focus-visible:ring-offset-2" aria-label="{{ $title }}"></a>
    @endif
</div>