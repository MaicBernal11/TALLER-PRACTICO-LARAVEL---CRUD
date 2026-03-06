@extends('layouts.app')

@section('content')

{{-- ── ALERTA ÉXITO ── --}}
@if(session('success'))
<div class="alert d-flex align-items-center gap-2 mb-4 alert-marca" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ── ERRORES ── --}}
@if ($errors->any())
<div class="alert-marca-error mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>Corrige los siguientes errores:</strong>
    </div>
    <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ── CABECERA ── --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="marca-header-icon">
            <i class="bi bi-plus-circle-fill"></i>
        </div>
        <div>
            <h4 class="marca-title mb-0">Nuevo Vehículo</h4>
            <p class="marca-sub mb-0">Registra un nuevo vehículo en el inventario</p>
        </div>
    </div>
    <a href="/vehiculos" class="btn-marca-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver a Vehículos
    </a>
</div>

{{-- ── CARD FORMULARIO ── --}}
<div class="marca-card">
    <div class="marca-card-band"></div>

    <div class="p-4">
        <form action="/vehiculos" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Marca --}}
                <div class="col-12">
                    <div class="mk-field">
                        <label for="marca_id" class="mk-label">
                            <i class="bi bi-bookmark-star"></i> Marca
                        </label>
                        <select name="marca_id" id="marca_id"
                            class="mk-input @error('marca_id') is-invalid @enderror"
                            required>
                            <option value="" disabled selected>Selecciona una marca…</option>
                            @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}"
                                {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
                                {{ $marca->nombre }}
                            </option>
                            @endforeach
                        </select>
                        @error('marca_id')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Modelo --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="modelo" class="mk-label">
                            <i class="bi bi-layers"></i> Modelo
                        </label>
                        <input type="text"
                            class="mk-input @error('modelo') is-invalid @enderror"
                            id="modelo" name="modelo"
                            value="{{ old('modelo') }}"
                            placeholder="Ej: Corolla, Civic, Ranger…"
                            required>
                        @error('modelo')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Color --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="color" class="mk-label">
                            <i class="bi bi-palette"></i> Color
                        </label>
                        <div class="mk-color-wrap">
                            <input type="text"
                                class="mk-input @error('color') is-invalid @enderror"
                                id="color" name="color"
                                value="{{ old('color') }}"
                                placeholder="Ej: Blanco Perla, Negro…"
                                required>
                            <input type="color"
                                class="mk-color-picker"
                                id="colorPicker"
                                title="Vista previa de color"
                                oninput="syncColor(this.value)">
                        </div>
                        @error('color')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Precio --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="precio" class="mk-label">
                            <i class="bi bi-currency-dollar"></i> Precio
                        </label>
                        <div class="mk-input-prefix-wrap">
                            <span class="mk-input-prefix">$</span>
                            <input type="number"
                                class="mk-input mk-input-with-prefix @error('precio') is-invalid @enderror"
                                id="precio" name="precio"
                                value="{{ old('precio') }}"
                                placeholder="0"
                                min="0" step="0.01"
                                required>
                        </div>
                        @error('precio')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Kilometraje --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="kilometraje" class="mk-label">
                            <i class="bi bi-speedometer2"></i> Kilometraje
                        </label>
                        <div class="mk-input-suffix-wrap">
                            <input type="number"
                                class="mk-input mk-input-with-suffix @error('kilometraje') is-invalid @enderror"
                                id="kilometraje" name="kilometraje"
                                value="{{ old('kilometraje') }}"
                                placeholder="0"
                                min="0"
                                required>
                            <span class="mk-input-suffix">km</span>
                        </div>
                        @error('kilometraje')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Estado --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="estado" class="mk-label">
                            <i class="bi bi-toggle-on"></i> Estado
                        </label>
                        <select name="estado" id="estado"
                            class="mk-input @error('estado') is-invalid @enderror">
                            <option value="" disabled selected>Selecciona un estado…</option>
                            <option value="nuevo" {{ old('estado') == 'nuevo'  ? 'selected' : '' }}>Nuevo</option>
                            <option value="usado" {{ old('estado') == 'usado'  ? 'selected' : '' }}>Usado</option>
                        </select>
                        @error('estado')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

            </div>{{-- /row --}}

            {{-- ── Acciones ── --}}
            <div class="mk-form-footer mt-4 pt-4">
                <button type="submit" class="btn-marca-primary">
                    <i class="bi bi-floppy me-1"></i>Guardar Vehículo
                </button>
                <a href="/vehiculos" class="btn-marca-secondary">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

{{-- ══════════ ESTILOS ══════════ --}}
<style>
    :root {
        --mk-red: #C0392B;
        --mk-red-hover: #E74C3C;
        --mk-dark: #1C1C1E;
        --mk-mid: #48484A;
        --mk-light: #F5F5F7;
        --mk-border: #E5E5EA;
        --mk-muted: #8A8A8E;
        --mk-radius: 10px;
        --mk-shadow: 0 2px 16px rgba(0, 0, 0, .06);
    }

    .alert-marca {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: var(--mk-radius);
        color: #166534;
        font-size: .88rem;
    }

    .alert-marca-error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-left: 3px solid #DC2626;
        border-radius: var(--mk-radius);
        color: #991B1B;
        padding: 1rem 1.2rem;
        font-size: .86rem;
    }

    .alert-marca-error i {
        color: #DC2626;
    }

    .marca-header-icon {
        width: 46px;
        height: 46px;
        background: var(--mk-red);
        border-radius: var(--mk-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #fff;
        box-shadow: 0 4px 12px rgba(192, 57, 43, .28);
        flex-shrink: 0;
    }

    .marca-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--mk-dark);
        letter-spacing: -.3px;
    }

    .marca-sub {
        font-size: .78rem;
        color: var(--mk-muted);
    }

    .btn-marca-primary,
    .btn-marca-secondary {
        display: inline-flex;
        align-items: center;
        border-radius: var(--mk-radius);
        padding: .5rem 1.1rem;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, transform .15s, box-shadow .2s;
        border: 1.5px solid transparent;
    }

    .btn-marca-primary {
        background: var(--mk-red);
        color: #fff;
        border-color: var(--mk-red);
    }

    .btn-marca-primary:hover {
        background: var(--mk-red-hover);
        border-color: var(--mk-red-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(192, 57, 43, .3);
    }

    .btn-marca-secondary {
        background: var(--mk-light);
        color: var(--mk-mid);
        border-color: var(--mk-border);
    }

    .btn-marca-secondary:hover {
        background: var(--mk-dark);
        color: #fff;
        border-color: var(--mk-dark);
        transform: translateY(-1px);
    }

    .marca-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--mk-border);
        box-shadow: var(--mk-shadow);
        overflow: hidden;
    }

    .marca-card-band {
        height: 4px;
        background: linear-gradient(90deg, var(--mk-red), var(--mk-red-hover));
    }

    /* ── Campos ── */
    .mk-field {
        display: flex;
        flex-direction: column;
        gap: .35rem;
    }

    .mk-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--mk-muted);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .mk-input {
        width: 100%;
        border: 1.5px solid var(--mk-border);
        border-radius: 8px;
        padding: .55rem .85rem;
        font-size: .88rem;
        color: var(--mk-dark);
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
        font-family: inherit;
        appearance: none;
    }

    .mk-input:focus {
        border-color: var(--mk-red);
        box-shadow: 0 0 0 3px rgba(192, 57, 43, .1);
        outline: none;
    }

    .mk-input.is-invalid {
        border-color: #DC2626;
    }

    .mk-input.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .12);
    }

    select.mk-input {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238A8A8E' d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right .75rem center;
        padding-right: 2rem;
        cursor: pointer;
    }

    .mk-error {
        font-size: .76rem;
        color: #DC2626;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── Input con prefijo $ ── */
    .mk-input-prefix-wrap,
    .mk-input-suffix-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .mk-input-prefix {
        position: absolute;
        left: 0;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 .7rem;
        font-size: .82rem;
        font-weight: 700;
        color: var(--mk-muted);
        background: var(--mk-light);
        border: 1.5px solid var(--mk-border);
        border-right: none;
        border-radius: 8px 0 0 8px;
        pointer-events: none;
    }

    .mk-input-with-prefix {
        border-radius: 0 8px 8px 0 !important;
        padding-left: .85rem;
    }

    .mk-input-suffix {
        position: absolute;
        right: 0;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 .7rem;
        font-size: .82rem;
        font-weight: 700;
        color: var(--mk-muted);
        background: var(--mk-light);
        border: 1.5px solid var(--mk-border);
        border-left: none;
        border-radius: 0 8px 8px 0;
        pointer-events: none;
    }

    .mk-input-with-suffix {
        border-radius: 8px 0 0 8px !important;
        padding-right: .85rem;
    }

    /* ── Input color ── */
    .mk-color-wrap {
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .mk-color-wrap .mk-input {
        flex: 1;
    }

    .mk-color-picker {
        width: 40px;
        height: 38px;
        border: 1.5px solid var(--mk-border);
        border-radius: 8px;
        padding: 2px;
        cursor: pointer;
        background: #fff;
        flex-shrink: 0;
    }

    /* ── Pie formulario ── */
    .mk-form-footer {
        border-top: 1px solid var(--mk-border);
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
        align-items: center;
    }
</style>

{{-- ── Color picker sync ── --}}
<script>
    function syncColor(hex) {
        // Solo actualiza el texto si el campo está vacío o tiene un valor hex previo
        const txt = document.getElementById('color');
        if (!txt.value || /^#[0-9A-Fa-f]{6}$/.test(txt.value)) {
            txt.value = hex;
        }
    }
</script>

@endsection