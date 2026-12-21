@props(['full' => false])

<button type="button" onclick="window.toggleTheme()" {{ $attributes->merge(['class' => $full ? 'side-link' : 'brand-icon-btn']) }} @unless ($full) aria-label="Cambiar entre tema claro y oscuro" title="Cambiar tema" @endunless>
    <span class="theme-light-only items-center gap-[0.8rem] inline-flex"><x-icon name="moon" /> @if ($full) Tema oscuro @endif</span>
    <span class="theme-dark-only items-center gap-[0.8rem]"><x-icon name="sun" /> @if ($full) Tema claro @endif</span>
</button>
