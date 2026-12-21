@php
    $estados = [
        'profile-updated' => 'Perfil actualizado.',
        'password-updated' => 'Contraseña actualizada.',
    ];
    $aviso = match (true) {
        session()->has('error') => ['message' => session('error'), 'type' => 'error'],
        session()->has('success') => ['message' => session('success'), 'type' => 'success'],
        isset($estados[session('status')]) => ['message' => $estados[session('status')], 'type' => 'success'],
        collect($errors->getBags())->contains(fn ($bag) => $bag->any()) => ['message' => 'Revisa los campos marcados.', 'type' => 'error'],
        default => null,
    };
@endphp

<div
    x-data="{
        show: false, message: '', type: 'success', timer: null,
        open(aviso) {
            this.message = aviso.message;
            this.type = aviso.type || 'success';
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 5000);
        },
    }"
    x-init="const aviso = @js($aviso); if (aviso) open(aviso)"
    @toast.window="open($event.detail)"
>
    <div class="toast" x-show="show" x-cloak x-transition.opacity role="status">
        <x-icon name="check" x-show="type === 'success'" />
        <x-icon name="alert" x-show="type !== 'success'" />
        <span class="flex-1" x-text="message"></span>
        <button type="button" @click="show = false" aria-label="Cerrar aviso"><x-icon name="close" size="18" /></button>
    </div>
</div>
