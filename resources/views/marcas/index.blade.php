<x-app-layout>
    
    

{{-- ── ALERTA ÉXITO ── --}}
@if(session('success'))
<div class="alert d-flex align-items-center gap-2 mb-4 alert-marca" role="alert"> 
    <i class="bi bi-check-circle-fill"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container">



{{-- ── CABECERA ── --}}
<div class="marca-header d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="marca-header-icon">
            <i class="bi bi-bookmark-star-fill"></i>
        </div>
        <div>
            <h4 class="marca-title mb-0">Lista de Marcas</h4>
            <p class="marca-sub mb-0">Gestión de marcas registradas en el sistema</p>
        </div>
    </div>
    <a href="/marcas/create" class="btn-marca-primary">
        <i class="bi bi-plus-lg me-1"></i>Nueva Marca
    </a>
</div>

{{-- ── TABLA CARD ── --}}
<div class="marca-card">

    {{-- Barra superior --}}
    <div class="marca-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="marca-card-title">
            <i class="bi bi-list-ul me-2"></i>Directorio de Marcas
        </span>
        <div class="d-flex align-items-center gap-2">
            <div class="marca-search-wrap">
                <i class="bi bi-search marca-search-icon"></i>
                <input type="text"
                    class="form-control form-control-sm marca-search"
                    placeholder="Buscar marca…"
                    id="searchInput"
                    onkeyup="filtrarTabla()">
            </div>
            <span class="marca-badge-count" id="contadorMarcas">
                {{ $marcas->count() }} marcas
            </span>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="table-responsive">
        <table class="table marca-table mb-0" id="tablaMarcas">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>País Origen</th>
                    <!-- <th>Logo</th> -->
                    <th>Tipo Empresa</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marcas as $index => $marca)
                <tr>
                    <td class="marca-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>

                    <td>
                        <span class="marca-nombre">{{ $marca->nombre }}</span>
                    </td>

                    <td>
                        <span class="marca-pais">
                            <i class="bi bi-geo-alt"></i>
                            {{ $marca->pais_origen }}
                        </span>
                    </td>

                    <!-- <td>
                        @if($marca->logo)
                        <img src="{{ $marca->logo }}"
                            alt="{{ $marca->nombre }}"
                            class="marca-logo-img">
                        @else
                        <span class="marca-no-logo">Sin logo</span>
                        @endif
                    </td> -->

                    <td>
                        <span class="marca-tipo">{{ $marca->tipo_empresa }}</span>
                    </td>

                    <td>
                        @if(strtolower($marca->estado) === 'activa')
                        <span class="marca-estado activo">
                            <i class="bi bi-circle-fill"></i> Activa
                        </span>
                        @else
                        <span class="marca-estado inactivo">
                            <i class="bi bi-circle"></i> Inactiva
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-1">
                            <a href="/marcas/show/{{ $marca->id }}"
                                class="btn-accion ver" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/marcas/edit/{{ $marca->id }}"
                                class="btn-accion editar" title="Editar">
                               <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="/marcas/delete/{{ $marca->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn-accion eliminar"
                                    title="Eliminar"
                                    onclick="return confirm('¿Eliminar la marca {{ $marca->nombre }}? Esta acción no se puede deshacer.')">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="marca-empty">
                        <i class="bi bi-bookmark-x"></i>
                        <span>No hay marcas registradas aún</span>
                        <a href="/marcas/create">+ Agregar primera marca</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pie --}}
    <div class="marca-card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-muted">
            <i class="bi bi-database me-1"></i>
            Total: <strong>{{ $marcas->count() }}</strong> marca(s)
        </small>
        {{-- {{ $marcas->links() }} si usas paginación Laravel --}}
    </div>

</div>

</div>

{{-- ══════════ ESTILOS ══════════ --}}
<style>
    /* ── Variables temáticas ── */
    :root {
        --mk-red: #C0392B;
        --mk-red-hover: #E74C3C;
        --mk-dark: #1C1C1E;
        --mk-green: #166534c3;
        --mk-mid: #48484A;
        --mk-light: #F5F5F7;
        --mk-border: #E5E5EA;
        --mk-muted: #8A8A8E;
        --mk-radius: 10px;
        --mk-shadow: 0 2px 16px rgba(0, 0, 0, .06);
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

    /* ── Botón principal ── */
    .btn-marca-primary {
        display: inline-flex;
        align-items: center;
        background: var(--mk-red);
        color: #fff;
        border: none;
        border-radius: var(--mk-radius);
        padding: .5rem 1.15rem;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s, transform .15s, box-shadow .2s;
    }

    .btn-marca-primary:hover {
        background: var(--mk-red-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(192, 57, 43, .3);
    }

    /* ── Card contenedor ── */
    .marca-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--mk-border);
        box-shadow: var(--mk-shadow);
        overflow: hidden;
    }

    /* ── Cabecera de card ── */
    .marca-card-header {
        padding: .9rem 1.4rem;
        border-bottom: 1px solid var(--mk-border);
        background: var(--mk-light);
    }

    .marca-card-title {
        font-size: .86rem;
        font-weight: 600;
        color: var(--mk-mid);
    }

    /* ── Buscador ── */
    .marca-search-wrap {
        position: relative;
    }

    .marca-search-icon {
        position: absolute;
        left: 9px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mk-muted);
        font-size: .78rem;
        pointer-events: none;
    }

    .marca-search {
        padding-left: 28px;
        border-radius: 8px;
        border: 1px solid var(--mk-border);
        font-size: .82rem;
        width: 200px;
        transition: border-color .2s, box-shadow .2s;
    }

    .marca-search:focus {
        border-color: var(--mk-red);
        box-shadow: 0 0 0 3px rgba(192, 57, 43, .1);
        outline: none;
    }

    .marca-badge-count {
        background: #fff;
        border: 1px solid var(--mk-border);
        color: var(--mk-muted);
        font-size: .74rem;
        font-weight: 600;
        border-radius: 20px;
        padding: .22rem .7rem;
        white-space: nowrap;
    }

    /* ── Tabla ── */
    .marca-table thead th {
        background: #FAFAFA;
        font-size: .70rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--mk-muted);
        font-weight: 700;
        border-bottom: 2px solid var(--mk-border);
        padding: .7rem 1rem;
    }

    .marca-table td {
        padding: .82rem 1rem;
        vertical-align: middle;
        font-size: .87rem;
        border-color: #F2F2F7;
        color: var(--mk-dark);
    }

    .marca-table tbody tr {
        transition: background .15s;
    }

    .marca-table tbody tr:hover {
        background: #FFF5F4;
    }

    /* Celdas */
    .marca-num {
        color: var(--mk-muted);
        font-size: .76rem;
        font-variant-numeric: tabular-nums;
    }

    .marca-nombre {
        font-weight: 600;
    }

    .marca-pais {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--mk-mid);
        font-size: .83rem;
    }

    .marca-pais i {
        color: var(--mk-muted);
    }

    .marca-tipo {
        font-size: .82rem;
        color: var(--mk-mid);
    }

    .marca-no-logo {
        font-size: .75rem;
        color: var(--mk-muted);
        font-style: italic;
    }

    /* Logo */
    .marca-logo-img {
        width: 64px;
        height: 38px;
        object-fit: contain;
        border-radius: 6px;
        background: var(--mk-light);
        padding: 4px;
        border: 1px solid var(--mk-border);
        display: block;
    }

    /* Estado */
    .marca-estado {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: .76rem;
        font-weight: 600;
        border-radius: 20px;
        padding: .22rem .75rem;
    }

    .marca-estado i {
        font-size: .4rem;
    }

    .marca-estado.activo {
        background: rgba(16, 185, 129, .1);
        color: #065F46;
    }

    .marca-estado.inactivo {
        background: rgba(107, 114, 128, .1);
        color: #4B5563;
    }

    /* ── Botones acción ── */
    .btn-accion {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 7px;
        font-size: .84rem;
        border: 1.5px solid var(--mk-border);
        background: transparent;
        color: var(--mk-mid);
        cursor: pointer;
        transition: all .18s;
        text-decoration: none;
        padding: 0;
    }
    .btn-accion.ver{
        border-color: #A5B4FC;
        color: #2c74ab;
    }
    .btn-accion.ver:hover {
        background: #2c74ab;
        border-color: #2c74ab;
        color: #fff;
    }
    .btn-accion.editar{
        border-color: #4e9a5fe6;
        color: #11843d;
    }
    .btn-accion.editar:hover {
        background: #11843d;
        border-color: #11843d;
        color: #fff;
    }

    .btn-accion.eliminar {
        border-color: #FECACA;
        color: #DC2626;
    }

    .btn-accion.eliminar:hover {
        background: #DC2626;
        border-color: #DC2626;
        color: #fff;
    }

    /* ── Estado vacío ── */
    .marca-empty {
        text-align: center;
        padding: 3.5rem 1rem !important;
        color: var(--mk-muted);
    }

    .marca-empty i {
        font-size: 2.5rem;
        display: block;
        opacity: .2;
        margin-bottom: .5rem;
    }

    .marca-empty span {
        display: block;
        font-size: .88rem;
    }

    .marca-empty a {
        color: var(--mk-red);
        font-size: .83rem;
        font-weight: 600;
        text-decoration: none;
        margin-top: .4rem;
        display: inline-block;
    }

    /* ── Pie de card ── */
    .marca-card-footer {
        padding: .8rem 1.4rem;
        border-top: 1px solid var(--mk-border);
        background: var(--mk-light);
    }
</style>

{{-- ── Script filtro ── --}}
<script>
    function filtrarTabla() {
        const q = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#tablaMarcas tbody tr');
        let n = 0;
        rows.forEach(r => {
            const visible = r.textContent.toLowerCase().includes(q);
            r.style.display = visible ? '' : 'none';
            if (visible) n++;
        });
        document.getElementById('contadorMarcas').textContent =
            n + ' marca' + (n !== 1 ? 's' : '');
    }
</script>



</x-app-layout>
    