@extends('layouts.app')

@section('title', 'Registrar Venta')
@section('page_title', 'Punto de Venta (POS)')
@section('page_subtitle', 'Registro transaccional de venta con descuento automático de inventario')

@section('content')
    <form method="POST" action="{{ route('ventas.store') }}" id="formNuevaVenta">
        @csrf
        <div class="row g-4">
            <!-- Selector de Productos y Partidas -->
            <div class="col-12 col-xl-8">
                <div class="sige-card p-4 mb-4">
                    <h6 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-box-seam text-primary me-1"></i>
                        Agregar Productos a la Venta
                    </h6>

                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-7">
                            <label class="form-label">Producto disponible</label>
                            <select id="selectorProducto" class="form-select">
                                <option value="">Seleccione un producto del catálogo...</option>
                                @foreach($productos as $prod)
                                    <option value="{{ $prod->id }}"
                                            data-sku="{{ $prod->sku }}"
                                            data-nombre="{{ $prod->nombre }}"
                                            data-precio="{{ (float) $prod->precio_venta }}"
                                            data-stock="{{ $prod->existencias }}"
                                            {{ $prod->existencias <= 0 ? 'disabled' : '' }}>
                                        [{{ $prod->sku }}] {{ $prod->nombre }} — ${{ number_format((float) $prod->precio_venta, 2) }} (Stock: {{ $prod->existencias }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <label class="form-label">Cantidad</label>
                            <input type="number" id="inputCantidadAdd" class="form-control" min="1" value="1">
                        </div>

                        <div class="col-6 col-md-3">
                            <button type="button" id="btnAgregarPartida" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle me-1"></i> Agregar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Partidas -->
                <div class="sige-card overflow-hidden">
                    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark">Partidas de la Venta</h6>
                        <span class="badge badge-soft-primary" id="contadorPartidas">0 artículos</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sige" id="tablaPartidas">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Producto</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-center" style="width: 130px;">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Quitar</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyPartidas">
                                <tr id="filaVacia">
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Seleccione productos arriba y haga clic en "Agregar" para armar la venta.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Resumen Financiero y Datos del Cliente -->
            <div class="col-12 col-xl-4">
                <div class="sige-card p-4">
                    <h6 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-person-check text-primary me-1"></i>
                        Datos de Facturación y Pago
                    </h6>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0">Cliente <span class="text-danger">*</span></label>
                            <a href="{{ route('clientes.create') }}" class="small text-decoration-none">+ Nuevo cliente</a>
                        </div>
                        <select name="cliente_id" class="form-select" required>
                            <option value="">Seleccione un cliente...</option>
                            @foreach($clientes as $cli)
                                <option value="{{ $cli->id }}" {{ (string) old('cliente_id') === (string) $cli->id ? 'selected' : '' }}>
                                    {{ $cli->nombre_completo }} ({{ $cli->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Método de Pago <span class="text-danger">*</span></label>
                        <select name="metodo_pago" class="form-select" required>
                            <option value="efectivo" {{ old('metodo_pago') === 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="tarjeta" {{ old('metodo_pago') === 'tarjeta' ? 'selected' : '' }}>Tarjeta de Crédito / Débito</option>
                            <option value="transferencia" {{ old('metodo_pago') === 'transferencia' ? 'selected' : '' }}>Transferencia SPEI</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notas / Observaciones</label>
                        <textarea name="notas" rows="2" class="form-control" placeholder="Opcional: número de referencia o comentarios de entrega">{{ old('notas') }}</textarea>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="aplicar_iva" value="0">
                        <input class="form-check-input" type="checkbox" name="aplicar_iva" id="checkIva" value="1" checked>
                        <label class="form-check-label small" for="checkIva">Desglosar IVA (16%)</label>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Subtotal:</span>
                            <span class="fw-semibold" id="lblSubtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Impuestos (IVA 16%):</span>
                            <span class="fw-semibold" id="lblImpuestos">$0.00</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Total a Pagar:</span>
                            <span class="fs-4 fw-bold text-primary" id="lblTotal">$0.00</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2" id="btnSubmitVenta" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Procesar y Emitir Folio
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selector = document.getElementById('selectorProducto');
        const inputCant = document.getElementById('inputCantidadAdd');
        const btnAgregar = document.getElementById('btnAgregarPartida');
        const tbody = document.getElementById('tbodyPartidas');
        const checkIva = document.getElementById('checkIva');
        const lblSubtotal = document.getElementById('lblSubtotal');
        const lblImpuestos = document.getElementById('lblImpuestos');
        const lblTotal = document.getElementById('lblTotal');
        const contadorPartidas = document.getElementById('contadorPartidas');
        const btnSubmit = document.getElementById('btnSubmitVenta');

        const partidas = new Map();

        function formatearMoneda(valor) {
            return '$' + valor.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function renderizarTabla() {
            tbody.innerHTML = '';

            if (partidas.size === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Seleccione productos arriba y haga clic en "Agregar" para armar la venta.
                        </td>
                    </tr>
                `;
                btnSubmit.disabled = true;
                contadorPartidas.textContent = '0 artículos';
                lblSubtotal.textContent = '$0.00';
                lblImpuestos.textContent = '$0.00';
                lblTotal.textContent = '$0.00';
                return;
            }

            let subtotalGeneral = 0;
            let totalUnidades = 0;
            let index = 0;

            partidas.forEach((item, id) => {
                const subtotal = item.precio * item.cantidad;
                subtotalGeneral += subtotal;
                totalUnidades += item.cantidad;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><code>${item.sku}</code></td>
                    <td>
                        <div class="fw-semibold">${item.nombre}</div>
                        <small class="text-muted">Disponible: ${item.stock}</small>
                        <input type="hidden" name="productos[${index}][producto_id]" value="${id}">
                    </td>
                    <td class="text-end">${formatearMoneda(item.precio)}</td>
                    <td class="text-center">
                        <input type="number" name="productos[${index}][cantidad]"
                               class="form-control form-control-sm text-center input-cant-fila"
                               data-id="${id}" min="1" max="${item.stock}" value="${item.cantidad}" required>
                    </td>
                    <td class="text-end fw-bold">${formatearMoneda(subtotal)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-light border btn-quitar" data-id="${id}">
                            <i class="bi bi-trash3 text-danger"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
                index++;
            });

            const iva = checkIva.checked ? subtotalGeneral * 0.16 : 0;
            const total = subtotalGeneral + iva;

            lblSubtotal.textContent = formatearMoneda(subtotalGeneral);
            lblImpuestos.textContent = formatearMoneda(iva);
            lblTotal.textContent = formatearMoneda(total);
            contadorPartidas.textContent = totalUnidades + ' unidades';
            btnSubmit.disabled = false;

            document.querySelectorAll('.input-cant-fila').forEach(input => {
                input.addEventListener('change', function () {
                    const prodId = this.getAttribute('data-id');
                    const p = partidas.get(prodId);
                    let nuevaCant = parseInt(this.value || '1', 10);
                    if (nuevaCant < 1) nuevaCant = 1;
                    if (nuevaCant > p.stock) {
                        alert('La cantidad solicitada supera el stock disponible (' + p.stock + ').');
                        nuevaCant = p.stock;
                    }
                    p.cantidad = nuevaCant;
                    renderizarTabla();
                });
            });

            document.querySelectorAll('.btn-quitar').forEach(btn => {
                btn.addEventListener('click', function () {
                    partidas.delete(this.getAttribute('data-id'));
                    renderizarTabla();
                });
            });
        }

        btnAgregar.addEventListener('click', function () {
            const option = selector.options[selector.selectedIndex];
            if (!option || !option.value) return;

            const id = option.value;
            const sku = option.getAttribute('data-sku');
            const nombre = option.getAttribute('data-nombre');
            const precio = parseFloat(option.getAttribute('data-precio'));
            const stock = parseInt(option.getAttribute('data-stock'), 10);
            const cantAgregar = parseInt(inputCant.value || '1', 10);

            if (cantAgregar < 1) return;

            const actual = partidas.has(id) ? partidas.get(id).cantidad : 0;
            if (actual + cantAgregar > stock) {
                alert('Stock insuficiente para "' + nombre + '". Disponible: ' + stock);
                return;
            }

            partidas.set(id, {
                sku: sku,
                nombre: nombre,
                precio: precio,
                stock: stock,
                cantidad: actual + cantAgregar
            });

            selector.value = '';
            inputCant.value = '1';
            renderizarTabla();
        });

        checkIva.addEventListener('change', renderizarTabla);
    });
</script>
@endpush

