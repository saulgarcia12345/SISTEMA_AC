<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}
?>

<link rel="stylesheet" href="modules/inspecciones_realizadas/inspecciones_realizadas.css">

<div class="container">
    <h2 class="mb-2">🔍 Inspecciones Realizadas</h2>

    <!-- Panel de Filtros -->
    <div class="card mb-4">
        <div class="card-header">🎯 Filtros de Búsqueda</div>
        <div class="card-body">
            <form id="formFiltros" class="row g-3">
                <!-- Fila 1: Fechas -->
                <div class="col-md-3">
                    <label class="form-label">Fecha Desde</label>
                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha Hasta</label>
                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Inspector</label>
                    <select name="inspector_id" id="inspector_id" class="form-select">
                        <option value="todos">Todos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Proceso</label>
                    <select name="proceso" id="proceso" class="form-select">
                        <option value="todos">Todos</option>
                    </select>
                </div>

                <!-- Fila 2: Códigos y Tipo -->
                <div class="col-md-2">
                    <label class="form-label">GIC</label>
                    <input type="text" name="gic" id="gic" class="form-control" placeholder="Buscar GIC">
                </div>
                <div class="col-md-2">
                    <label class="form-label">IB</label>
                    <input type="text" name="ib" id="ib" class="form-control" placeholder="Buscar IB">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipo Inspección</label>
                    <select name="tipo_inspeccion" id="tipo_inspeccion" class="form-select">
                        <option value="todos">Todos</option>
                        <option value="Piezas">Piezas</option>
                        <option value="Ensamble">Ensamble</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Ensamble</label>
                    <select name="ensamble" id="ensamble" class="form-select">
                        <option value="todos">Todos</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Soldador</label>
                    <select name="soldador_id" id="soldador_id" class="form-select">
                        <option value="todos">Todos</option>
                    </select>
                </div>

                <!-- Fila 3: Subcategoría y Botones -->
                <div class="col-md-6">
                    <label class="form-label">Subcategoría</label>
                    <input type="text" name="subcategoria" id="subcategoria" class="form-control" placeholder="Buscar subcategoría">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">🔍 Buscar</button>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-secondary w-100" id="btnLimpiarFiltros">🧹 Limpiar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Panel de Totales -->
    <div class="card mb-4" id="panelTotales" style="display: none;">
        <div class="card-header">📊 Resumen de Resultados</div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number" id="totalInspecciones">0</div>
                        <div class="stat-label">Inspecciones</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number text-primary" id="totalPiezas">0</div>
                        <div class="stat-label">Piezas Revisadas</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number text-success" id="totalLiberadas">0</div>
                        <div class="stat-label">Liberadas</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number text-danger" id="totalPnc">0</div>
                        <div class="stat-label">PNC</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Inspecciones -->
    <div class="card">
        <div class="card-header">📋 Resultados de Inspecciones</div>
        <div class="card-body p-0">
            <div id="tablaInspecciones"></div>
        </div>
    </div>
</div>

<!-- Modal de Detalle -->
<div class="modal fade" id="modalDetalle" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📄 Detalle de Inspección</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleContenido">
                <!-- Se llenará dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script src="modules/inspecciones_realizadas/inspecciones_realizadas.js"></script>