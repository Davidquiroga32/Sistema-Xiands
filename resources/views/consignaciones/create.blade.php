@extends('layouts.app')

@section('title', 'Nueva consignación')
@section('content_class', 'content-narrow')

@section('content')
    <x-page-header title="Nueva consignación" :back="route('consignaciones.index')" back-label="Consignaciones" />

    <form method="POST" action="{{ route('consignaciones.store') }}" enctype="multipart/form-data" class="card card-pad"
        x-data="{
            leyendo: false,
            datos: null,
            abierto: false,
            async leer(archivo) {
                if (!archivo.type.startsWith('image/')) return;
                this.leyendo = true;
                const cuerpo = new FormData();
                cuerpo.append('comprobante', archivo);
                cuerpo.append('_token', document.querySelector('meta[name=csrf-token]').content);
                try {
                    const respuesta = await fetch(@js(route('ocr.procesar')), { method: 'POST', body: cuerpo, headers: { Accept: 'application/json' } });
                    const json = await respuesta.json();
                    if (json.success && json.datos && Object.values(json.datos).some(Boolean)) {
                        this.datos = json.datos;
                        this.abierto = true;
                    }
                } catch (e) {
                    // La lectura automática es opcional: si falla, se llena a mano.
                } finally {
                    this.leyendo = false;
                }
            },
            usar() {
                const d = this.datos;
                if (d.valor) this.$dispatch('set-money-valor-consignado', d.valor);
                const partes = (d.fecha || '').split(/[\/\-.]/);
                if (partes[2]?.length === 4) {
                    document.getElementById('fecha_consignacion').value = [partes[2], partes[1].padStart(2, '0'), partes[0].padStart(2, '0')].join('-');
                }
                const nota = [d.referencia, d.banco].filter(Boolean).join(' — ');
                if (nota) document.getElementById('observacion').value = nota;
                this.abierto = false;
            },
        }"
        @comprobante-elegido="leer($event.detail)">
        @csrf
        @include('consignaciones._form')

        <x-comprobante-input>
            <p class="hint" x-show="leyendo" x-cloak role="status">Leyendo el comprobante…</p>
        </x-comprobante-input>

        <button type="submit" class="btn btn-primary btn-block sm:w-auto">Guardar consignación</button>

        <x-bottom-sheet show="abierto" title="Datos del comprobante">
            <dl class="details">
                <div x-show="datos?.fecha"><dt>Fecha</dt><dd x-text="datos?.fecha"></dd></div>
                <div x-show="datos?.valor"><dt>Valor</dt><dd x-text="'$ ' + Number(datos?.valor || 0).toLocaleString('es-CO')"></dd></div>
                <div x-show="datos?.banco"><dt>Banco</dt><dd x-text="datos?.banco"></dd></div>
                <div x-show="datos?.referencia"><dt>Referencia</dt><dd x-text="datos?.referencia"></dd></div>
            </dl>
            <div class="sheet-actions">
                <button type="button" class="btn btn-secondary" @click="abierto = false">Llenar a mano</button>
                <button type="button" class="btn btn-primary" @click="usar()">Usar estos datos</button>
            </div>
        </x-bottom-sheet>
    </form>
@endsection
