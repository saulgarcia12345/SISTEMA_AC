<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}
?>

<link rel="stylesheet" href="modules/evaluacion/evaluacion.css">

<div class="container-fluid mt-4">
    <!-- Encabezado Principal -->
    <div class="mb-4">
        <h2 class="text-primary fw-bold mb-2">
            <i class="fas fa-chart-line me-2"></i>Módulo de Evaluación de Desempeño
        </h2>
        <p class="text-muted">Análisis y métricas de rendimiento del personal de inspección y soldadura</p>
    </div>

    <!-- Navegación entre vistas -->
    <div class="d-flex gap-3 mb-4">
        <button class="btn btn-primary btn-lg shadow-sm" id="btnInspector" onclick="cambiarVista('inspector')">
            <i class="fas fa-user-check me-2"></i>Evaluación de Inspectores
        </button>
        <button class="btn btn-outline-warning btn-lg" id="btnSoldador" onclick="cambiarVista('soldador')">
            <i class="fas fa-fire me-2"></i>Evaluación de Soldadores
        </button>
    </div>

    <!-- ============================================ -->
    <!-- VISTA: EVALUACIÓN DE INSPECTORES -->
    <!-- ============================================ -->
    <div id="vista-inspector" class="vista-contenido" style="display: block;">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-user-check me-2"></i>Evaluación de Inspectores
                    </h4>
                    <span class="badge bg-light text-primary fs-6">
                        <i class="fas fa-users me-1"></i><span id="contadorInspectores">0</span> Registros
                    </span>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Panel de Filtros -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-gradient-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filtros de Búsqueda
                        </h5>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-user me-1"></i>Inspector
                                </label>
                                <select id="filtroInspector" class="form-select form-select-lg border-2">
                                    <option value="">Todos los Inspectores</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-calendar-alt me-1"></i>Fecha Inicio
                                </label>
                                <input type="date" id="fechaInicioInspector" class="form-control form-control-lg border-2">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-calendar-check me-1"></i>Fecha Fin
                                </label>
                                <input type="date" id="fechaFinInspector" class="form-control form-control-lg border-2">
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <button class="btn btn-outline-secondary btn-lg px-4" onclick="limpiarFiltrosInspector()">
                                <i class="fas fa-redo me-2"></i>Limpiar
                            </button>
                            <button class="btn btn-primary btn-lg px-5 shadow" onclick="aplicarFiltrosInspector()">
                                <i class="fas fa-search me-2"></i>Buscar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Resultados -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-table me-2"></i>Resultados
                            </h5>
                            <button class="btn btn-light btn-sm" onclick="exportarInspectoresExcel()">
                                <i class="fas fa-file-excel me-1"></i>Exportar Excel
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-container-scroll">
                            <table class="table table-hover table-bordered mb-0 table-fixed">
                                <thead class="table-dark sticky-header">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">#</th>
                                        <th style="width: 180px;">Inspector</th>
                                        <th class="text-center" style="width: 110px;">Total<br>Inspecciones</th>
                                        <th class="text-center" style="width: 110px;">Piezas<br>Inspeccionadas</th>
                                        <th class="text-center" style="width: 110px;">Ensambles<br>Inspeccionados</th>
                                        <th class="text-center" style="width: 120px;">Inspecciones<br>con Soldadura</th>
                                        <th class="text-center" style="width: 120px;">Ensambles<br>con Soldadura</th>
                                        <th class="text-center" style="width: 100px;">Incidencias</th>
                                        <th class="text-center" style="width: 90px;">% Eficacia</th>
                                        <th class="text-center" style="width: 100px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaInspectores">
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                            <p class="mt-3 text-muted">Cargando datos de inspectores...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- VISTA: EVALUACIÓN DE SOLDADORES -->
    <!-- ============================================ -->
    <div id="vista-soldador" class="vista-contenido" style="display: none;">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-warning text-dark">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-fire me-2"></i>Evaluación de Soldadores
                    </h4>
                    <span class="badge bg-dark text-warning fs-6">
                        <i class="fas fa-users me-1"></i><span id="contadorSoldadores">0</span> Registros
                    </span>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Panel de Filtros -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-gradient-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filtros de Búsqueda
                        </h5>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-user-tie me-1"></i>Soldador
                                </label>
                                <select id="filtroSoldador" class="form-select form-select-lg border-2">
                                    <option value="">Todos los Soldadores</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-building me-1"></i>Ensamble
                                </label>
                                <select id="filtroEnsambleSoldador" class="form-select form-select-lg border-2">
                                    <option value="">Todos</option>
                                    <option value="E1">E1</option>
                                    <option value="E2">E2</option>
                                    <option value="E3">E3</option>
                                    <option value="E4">E4</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-calendar-alt me-1"></i>Fecha Inicio
                                </label>
                                <input type="date" id="fechaInicioSoldador" class="form-control form-control-lg border-2">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary">
                                    <i class="fas fa-calendar-check me-1"></i>Fecha Fin
                                </label>
                                <input type="date" id="fechaFinSoldador" class="form-control form-control-lg border-2">
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <button class="btn btn-outline-secondary btn-lg px-4" onclick="limpiarFiltrosSoldador()">
                                <i class="fas fa-redo me-2"></i>Limpiar
                            </button>
                            <button class="btn btn-warning btn-lg px-5 shadow" onclick="aplicarFiltrosSoldador()">
                                <i class="fas fa-search me-2"></i>Buscar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Resultados -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-table me-2"></i>Resultados
                            </h5>
                            <button class="btn btn-dark btn-sm" onclick="exportarSoldadoresExcel()">
                                <i class="fas fa-file-excel me-1"></i>Exportar Excel
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-container-scroll">
                            <table class="table table-hover table-bordered mb-0 table-fixed">
                                <thead class="table-dark sticky-header">
                                    <tr>
                                        <th class="text-center" style="width: 60px;">#</th>
                                        <th style="width: 200px;">Soldador</th>
                                        <th class="text-center" style="width: 100px;">Número</th>
                                        <th class="text-center" style="width: 100px;">Ensamble</th>
                                        <th class="text-center" style="width: 120px;">Total<br>Inspecciones</th>
                                        <th class="text-center" style="width: 120px;">Ensambles<br>Soldados</th>
                                        <th class="text-center" style="width: 120px;">Ensambles<br>Liberados</th>
                                        <th class="text-center" style="width: 130px;">Inspecciones con<br>Discontinuidades</th>
                                        <th class="text-center" style="width: 100px;">% Calidad</th>
                                        <th class="text-center" style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaSoldadores">
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <div class="spinner-border text-warning" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                            <p class="mt-3 text-muted">Cargando datos de soldadores...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Modal: Detalle de Inspector -->
<div class="modal fade" id="modalDetalleInspector" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-check me-2"></i>Detalle de Inspector
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetalleInspectorContenido">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
</div>

<!-- Modal: Detalle de Soldador -->
<div class="modal fade" id="modalDetalleSoldador" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-fire me-2"></i>Detalle de Soldador
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetalleSoldadorContenido">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
</div>

<script src="modules/evaluacion/evaluacion.js"></script>