@props(['icon' => 'search'])

<div class="empty">
    <x-icon :name="$icon" size="32" />
    {{ $slot }}
</div>
