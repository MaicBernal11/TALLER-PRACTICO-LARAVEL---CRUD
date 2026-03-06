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

{{-- ── CABECERA ── --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="marca-header-icon">
            <i class="bi bi-plus-circle-fill"></i>
        </div>
        <div>
            <h4 class="marca-title mb-0">Nueva Marca</h4>
            <p class="marca-sub mb-0">Registra un nuevo fabricante en el sistema</p>
        </div>
    </div>
    <a href="/marcas" class="btn-marca-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver a Marcas
    </a>
</div>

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

{{-- ── CARD FORMULARIO ── --}}
<div class="marca-card">
    <div class="marca-card-band"></div>

    <div class="p-4">

        {{-- Preview logo (oculto hasta que el usuario escriba una URL) --}}
        <div class="marca-logo-preview mb-4" id="logoPreviewWrap" style="display:none!important;">
            <img src="" alt="Preview Logo" id="logoPreview">
            <div>
                <p class="marca-dato-label mb-1"><i class="bi bi-image"></i> Vista previa del logo</p>
                <p class="mb-0" style="font-size:.8rem;color:var(--mk-muted);">Actualiza la URL para cambiar la imagen</p>
            </div>
        </div>

        <form action="/marcas" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Nombre --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="nombre" class="mk-label">
                            <i class="bi bi-bookmark"></i> Nombre
                        </label>
                        <input type="text"
                            class="mk-input @error('nombre') is-invalid @enderror"
                            id="nombre" name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Ej: Toyota"
                            required>
                        @error('nombre')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- País de Origen --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="pais_origen" class="mk-label">
                            <i class="bi bi-geo-alt"></i> País de Origen
                        </label>
                        <input type="text"
                            class="mk-input @error('pais_origen') is-invalid @enderror"
                            id="pais_origen" name="pais_origen"
                            value="{{ old('pais_origen') }}"
                            placeholder="Ej: Japón"
                            required>
                        @error('pais_origen')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Año de Fundación --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="anio_fundacion" class="mk-label">
                            <i class="bi bi-calendar3"></i> Año de Fundación
                        </label>
                        <input type="number"
                            class="mk-input @error('anio_fundacion') is-invalid @enderror"
                            id="anio_fundacion" name="anio_fundacion"
                            value="{{ old('anio_fundacion') }}"
                            placeholder="Ej: 1937"
                            min="1800" max="{{ date('Y') }}"
                            required>
                        @error('anio_fundacion')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Fundador --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="fundador" class="mk-label">
                            <i class="bi bi-person"></i> Fundador
                        </label>
                        <input type="text"
                            class="mk-input @error('fundador') is-invalid @enderror"
                            id="fundador" name="fundador"
                            value="{{ old('fundador') }}"
                            placeholder="Ej: Kiichiro Toyoda"
                            required>
                        @error('fundador')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Logo URL --}}
                <div class="col-12">
                    <div class="mk-field">
                        <label for="logo" class="mk-label">
                            <i class="bi bi-link-45deg"></i> Logo (URL)
                        </label>
                        <input type="text"
                            class="mk-input @error('logo') is-invalid @enderror"
                            id="logo" name="logo"
                            value="{{ old('logo') }}"
                            placeholder="https://ejemplo.com/logo.png"
                            oninput="previewLogo(this.value)"
                            required>
                        @error('logo')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Descripción --}}
                <div class="col-12">
                    <div class="mk-field">
                        <label for="descripcion" class="mk-label">
                            <i class="bi bi-text-left"></i> Descripción
                        </label>
                        <textarea class="mk-input @error('descripcion') is-invalid @enderror"
                            id="descripcion" name="descripcion"
                            rows="3"
                            placeholder="Breve historia o descripción de la marca…"
                            required>{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                        <span class="mk-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Tipo de Empresa --}}
                <div class="col-md-6">
                    <div class="mk-field">
                        <label for="tipo_empresa" class="mk-label">
                            <i class="bi bi-building"></i> Tipo de Empresa
                        </label>
                        <select name="tipo_empresa" id="tipo_empresa"
                            class="mk-input @error('tipo_empresa') is-invalid @enderror">
                            <option value="" disabled selected>Selecciona un tipo…</option>
                            <option value="lujo" {{ old('tipo_empresa') == 'lujo'       ? 'selected' : '' }}>Lujo</option>
                            <option value="deportiva" {{ old('tipo_empresa') == 'deportiva'  ? 'selected' : '' }}>Deportiva</option>
                            <option value="comercial" {{ old('tipo_empresa') == 'comercial'  ? 'selected' : '' }}>Comercial</option>
                        </select>
                        @error('tipo_empresa')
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
                            <option value="activa" {{ old('estado') == 'activa'   ? 'selected' : '' }}>Activa</option>
                            <option value="inactiva" {{ old('estado') == 'inactiva' ? 'selected' : '' }}>Inactiva</option>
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
                    <i class="bi bi-floppy me-1"></i>Guardar Marca
                </button>
                <a href="/marcas" class="btn-marca-secondary">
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

    .marca-logo-preview {
        display: flex !important;
        align-items: center;
        gap: 1rem;
        background: var(--mk-light);
        border: 1px solid var(--mk-border);
        border-radius: var(--mk-radius);
        padding: 1rem 1.25rem;
    }

    .marca-logo-preview img {
        width: 80px;
        height: 50px;
        object-fit: contain;
        border-radius: 6px;
        background: #fff;
        padding: 4px;
        border: 1px solid var(--mk-border);
        flex-shrink: 0;
    }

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

    textarea.mk-input {
        resize: vertical;
        min-height: 90px;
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

    .mk-form-footer {
        border-top: 1px solid var(--mk-border);
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .marca-dato-label {
        font-size: .70rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--mk-muted);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
    }
</style>

{{-- ── Preview logo en tiempo real ── --}}
<script>
    function previewLogo(url) {
        const wrap = document.getElementById('logoPreviewWrap');
        const img = document.getElementById('logoPreview');
        if (url && url.startsWith('http')) {
            wrap.style.display = 'flex';
            img.src = url;
        } else {
            wrap.style.display = 'none';
        }
    }
</script>

@endsection