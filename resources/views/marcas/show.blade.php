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
            <i class="bi bi-bookmark-star-fill"></i>
        </div>
        <div>
            <h4 class="marca-title mb-0">Detalle de Marca</h4>
            <p class="marca-sub mb-0">Información completa del fabricante</p>
        </div>
    </div>
    <a href="/marcas" class="btn-marca-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver a Marcas
    </a>
</div>

{{-- ── CARD DETALLE ── --}}
<div class="marca-card">

    {{-- Franja superior de color --}}
    <div class="marca-card-band"></div>

    <div class="card-body p-4">
        <div class="row g-4 align-items-start">

            {{-- ── Logo ── --}}
            <div class="col-md-4 text-center">
                <div class="marca-logo-wrap">
                    <img src="{{ $marca->logo }}"
                         alt="{{ $marca->nombre }} Logo"
                         class="marca-logo-detail img-fluid">
                </div>
                {{-- Estado debajo del logo --}}
                <div class="mt-3">
                    @if(strtolower($marca->estado) === 'activa')
                        <span class="marca-estado activo">
                            <i class="bi bi-circle-fill"></i> Activa
                        </span>
                    @else
                        <span class="marca-estado inactivo">
                            <i class="bi bi-circle"></i> Inactiva
                        </span>
                    @endif
                </div>
            </div>

            {{-- ── Info ── --}}
            <div class="col-md-8">

                {{-- Nombre grande --}}
                <h2 class="marca-nombre-detail mb-1">{{ $marca->nombre }}</h2>
                <p class="marca-pais mb-4">
                    <i class="bi bi-geo-alt"></i> {{ $marca->pais_origen }}
                </p>

                {{-- Grid de datos --}}
                <div class="row g-3 mb-4">

                    <div class="col-sm-6">
                        <div class="marca-dato">
                            <span class="marca-dato-label">
                                <i class="bi bi-calendar3"></i> Año de Fundación
                            </span>
                            <span class="marca-dato-valor">{{ $marca->anio_fundacion }}</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="marca-dato">
                            <span class="marca-dato-label">
                                <i class="bi bi-person"></i> Fundador
                            </span>
                            <span class="marca-dato-valor">{{ $marca->fundador }}</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="marca-dato">
                            <span class="marca-dato-label">
                                <i class="bi bi-building"></i> Tipo de Empresa
                            </span>
                            <span class="marca-dato-valor">{{ $marca->tipo_empresa }}</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="marca-dato">
                            <span class="marca-dato-label">
                                <i class="bi bi-geo-alt"></i> País de Origen
                            </span>
                            <span class="marca-dato-valor">{{ $marca->pais_origen }}</span>
                        </div>
                    </div>

                </div>

                {{-- Descripción --}}
                <div class="marca-descripcion mb-4">
                    <span class="marca-dato-label mb-2 d-block">
                        <i class="bi bi-text-left"></i> Descripción
                    </span>
                    <p class="mb-0">{{ $marca->descripcion }}</p>
                </div>

                {{-- Acciones --}}
                <div class="d-flex gap-2 flex-wrap">
                    <a href="/marcas/edit/{{ $marca->id }}" class="btn-marca-primary">
                        <i class="bi bi-pencil me-1"></i>Editar Marca
                    </a>
                    <a href="/marcas" class="btn-marca-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Volver
                    </a>
                    <form action="/marcas/delete/{{ $marca->id }}" method="POST" class="d-inline ms-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-marca-danger"
                                onclick="return confirm('¿Eliminar la marca {{ $marca->nombre }}? Esta acción no se puede deshacer.')">
                            <i class="bi bi-trash3 me-1"></i>Eliminar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ══════════ ESTILOS ══════════ --}}
<style>

:root {
    --mk-red:      #C0392B;
    --mk-red-hover:#E74C3C;
    --mk-dark:     #1C1C1E;
    --mk-mid:      #48484A;
    --mk-light:    #F5F5F7;
    --mk-border:   #E5E5EA;
    --mk-muted:    #8A8A8E;
    --mk-radius:   10px;
    --mk-shadow:   0 2px 16px rgba(0,0,0,.06);
}

/* ── Alerta ── */
.alert-marca {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: var(--mk-radius);
    color: #166534;
    font-size: .88rem;
}

/* ── Cabecera ── */
.marca-header-icon {
    width: 46px; height: 46px;
    background: var(--mk-red);
    border-radius: var(--mk-radius);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; color: #fff;
    box-shadow: 0 4px 12px rgba(192,57,43,.28);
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

/* ── Botones ── */
.btn-marca-primary,
.btn-marca-secondary,
.btn-marca-danger {
    display: inline-flex; align-items: center;
    border: none;
    border-radius: var(--mk-radius);
    padding: .5rem 1.1rem;
    font-size: .85rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, transform .15s, box-shadow .2s;
}
.btn-marca-primary {
    background: var(--mk-red); color: #fff;
}
.btn-marca-primary:hover {
    background: var(--mk-red-hover); color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 5px 14px rgba(192,57,43,.3);
}
.btn-marca-secondary {
    background: var(--mk-light);
    color: var(--mk-mid);
    border: 1.5px solid var(--mk-border);
}
.btn-marca-secondary:hover {
    background: var(--mk-dark); color: #fff;
    border-color: var(--mk-dark);
    transform: translateY(-1px);
}
.btn-marca-danger {
    background: #FEF2F2;
    color: #DC2626;
    border: 1.5px solid #FECACA;
}
.btn-marca-danger:hover {
    background: #DC2626; color: #fff;
    border-color: #DC2626;
    transform: translateY(-1px);
}

/* ── Card ── */
.marca-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid var(--mk-border);
    box-shadow: var(--mk-shadow);
    overflow: hidden;
}
.marca-card-band {
    height: 4px;
    background: linear-gradient(90deg, var(--mk-red) 0%, var(--mk-red-hover) 100%);
}

/* ── Logo ── */
.marca-logo-wrap {
    background: var(--mk-light);
    border-radius: 12px;
    border: 1px solid var(--mk-border);
    padding: 2rem;
    display: flex; align-items: center; justify-content: center;
    min-height: 180px;
}
.marca-logo-detail {
    max-height: 140px;
    object-fit: contain;
}

/* ── Estado ── */
.marca-estado {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: .76rem; font-weight: 600;
    border-radius: 20px; padding: .25rem .85rem;
}
.marca-estado i        { font-size: .4rem; }
.marca-estado.activo   { background: rgba(16,185,129,.1);  color: #065F46; }
.marca-estado.inactivo { background: rgba(107,114,128,.1); color: #4B5563; }

/* ── Info ── */
.marca-nombre-detail {
    font-size: 1.7rem;
    font-weight: 700;
    color: var(--mk-dark);
    letter-spacing: -.4px;
}
.marca-pais {
    display: inline-flex; align-items: center; gap: 5px;
    color: var(--mk-muted); font-size: .85rem;
}

/* ── Bloques de dato ── */
.marca-dato {
    background: var(--mk-light);
    border: 1px solid var(--mk-border);
    border-radius: var(--mk-radius);
    padding: .75rem 1rem;
    height: 100%;
}
.marca-dato-label {
    font-size: .70rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--mk-muted);
    font-weight: 700;
    display: flex; align-items: center; gap: 5px;
    margin-bottom: .3rem;
}
.marca-dato-valor {
    font-size: .92rem;
    font-weight: 600;
    color: var(--mk-dark);
    display: block;
}

/* ── Descripción ── */
.marca-descripcion {
    background: var(--mk-light);
    border: 1px solid var(--mk-border);
    border-left: 3px solid var(--mk-red);
    border-radius: var(--mk-radius);
    padding: 1rem;
    font-size: .88rem;
    color: var(--mk-mid);
    line-height: 1.6;
}
</style>

@endsection