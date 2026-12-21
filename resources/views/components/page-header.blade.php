@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => 'Volver'])

@if ($back)
    <a href="{{ $back }}" class="back-link"><x-icon name="back" size="18" /> {{ $backLabel }}</a>
@endif

<div class="page-head">
    <div class="min-w-0">
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p class="page-sub">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</div>
