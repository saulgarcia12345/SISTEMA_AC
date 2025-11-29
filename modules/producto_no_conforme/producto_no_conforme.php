<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}
?>

<link rel="stylesheet" href="modules/producto_no_conforme/producto_no_conforme.css">

<div class="container mt-4">
    <h2 class="mb-4 text-danger">❌ Producto No Conforme (PNC)</h2>

    <!-- Card de Filtros -->
    <div class="card mb-4 shadow border-0">
        <div class="card-header bg-danger text-white border-0">
            <div class="d-flex align-items-center">
                <i class="fas fa-filter me-2 fs-5"></i>
                <h5 class="mb-0 fw-bold">🔍 Filtros de Búsqueda</h5>
            </div>
        </div>
        <div class="card-body bg-light">
            <div class="row g-3 mb-3">
                <!-- GIC -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-building me-1"></i> GIC
                    </label>
                    <select id="filtroGIC" class="form-select form-select-lg border-2">
                        <option value="">Todos los GICs</option>
                    </select>
                </div>

                <!-- IB -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-barcode me-1"></i> IB
                    </label>
                    <select id="filtroIB" class="form-select form-select-lg border-2">
                        <option value="">Todos los IBs</option>
                    </select>
                </div>

                <!-- Fecha Inicio -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-calendar-alt me-1"></i> Fecha Inicio
                    </label>
                    <input type="date" id="fechaInicio" class="form-control form-control-lg border-2">
                </div>

                <!-- Fecha Fin -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-calendar-check me-1"></i> Fecha Fin
                    </label>
                    <input type="date" id="fechaFin" class="form-control form-control-lg border-2">
                </div>

                <!-- Inspector -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-user me-1"></i> Inspector
                    </label>
                    <select id="filtroInspector" class="form-select form-select-lg border-2">
                        <option value="">Todos los Inspectores</option>
                    </select>
                </div>

                <!-- Proceso -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary">
                        <i class="fas fa-wrench me-1"></i> Proceso
                    </label>
                    <select id="filtroProceso" class="form-select form-select-lg border-2">
                        <option value="">Todos los Procesos</option>
                    </select>
                </div>
            </div>

            <!-- Proceso Origen -->
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary">
                    <i class="fas fa-industry me-1"></i> Proceso que genera
                </label>
                <div class="card border-2" id="contenedorProcesoOrigen" style="max-height: 120px; overflow-y: auto;">
                    <div class="card-body p-3">
                        <div class="form-check mb-1">
                            <input class="form-check-input" 
                                type="checkbox" 
                                id="checkTodosProcesos" 
                                checked>
                            <label class="form-check-label" for="checkTodosProcesos">
                                Todos
                            </label>
                        </div>
                        <div id="contenedorCheckboxesProcesos">
                            <!-- Los checkboxes se cargarán aquí dinámicamente -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex gap-2 justify-content-end">
                        <button class="btn btn-outline-secondary btn-lg px-4" onclick="limpiarFiltros()">
                            <i class="fas fa-redo me-2"></i>🧹 Limpiar
                        </button>
                        <button class="btn btn-danger btn-lg px-5 shadow" onclick="buscarPNC()">
                            <i class="fas fa-search me-2"></i>🔎 Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de IBs y GICs -->
    <div class="card mb-4 shadow border-0">
        <div class="card-header bg-primary text-white border-0">
            <div class="d-flex align-items-center">
                <i class="fas fa-chart-bar me-2 fs-5"></i>
                <h5 class="mb-0 fw-bold">📊 Estadísticas de IBs y GICs</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <!-- Cantidad de IBs Registrados -->
                <div class="col-md-3">
                    <div class="stat-card text-center p-3 bg-light rounded border-start border-primary border-4">
                        <h3 class="text-primary mb-0" id="totalIBsRegistrados">0</h3>
                        <small class="text-muted">IBs Registrados</small>
                    </div>
                </div>

                <!-- Cantidad de GICs Registrados -->
                <div class="col-md-3">
                    <div class="stat-card text-center p-3 bg-light rounded border-start border-primary border-4">
                        <h3 class="text-primary mb-0" id="totalGICsRegistrados">0</h3>
                        <small class="text-muted">GICs Registrados</small>
                    </div>
                </div>

                <!-- Cantidad de IBs con PNC -->
                <div class="col-md-3">
                    <div class="stat-card text-center p-3 bg-light rounded border-start border-danger border-4">
                        <h3 class="text-danger mb-0" id="totalIBsConPNC">0</h3>
                        <small class="text-muted">IBs con PNC</small>
                    </div>
                </div>

                <!-- Cantidad de GICs con PNC -->
                <div class="col-md-3">
                    <div class="stat-card text-center p-3 bg-light rounded border-start border-danger border-4">
                        <h3 class="text-danger mb-0" id="totalGICsConPNC">0</h3>
                        <small class="text-muted">GICs con PNC</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Inspecciones -->
    <div class="card mb-4 shadow border-0">
        <div class="card-header bg-secondary text-white border-0">
            <div class="d-flex align-items-center">
                <i class="fas fa-clipboard-check me-2 fs-5"></i>
                <h5 class="mb-0 fw-bold">📋 Estadísticas de Inspecciones</h5>
            </div>
        </div>
        <div class="card-body">
            <!-- SECCIÓN 1: RESUMEN GENERAL -->
            <div class="mb-5">
                <h6 class="text-secondary fw-bold mb-3" style="border-bottom: 2px solid #6c757d; padding-bottom: 8px;">
                    <i class="fas fa-summary me-2"></i>Resumen General
                </h6>
                <div class="row g-3">
                    <!-- Total de Inspecciones -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-secondary border-4">
                            <h3 class="text-secondary mb-0" id="totalInspecciones">0</h3>
                            <small class="text-muted">Total de Inspecciones</small>
                        </div>
                    </div>

                    <!-- Inspecciones Correctas -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-success border-4">
                            <h3 class="text-success mb-0" id="totalInspeccionesCorrectas">0</h3>
                            <small class="text-muted">Inspecciones sin PNC</small>
                        </div>
                    </div>

                    <!-- Inspecciones con PNC -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-danger border-4">
                            <h3 class="text-danger mb-0" id="totalInspeccionesConPNC">0</h3>
                            <small class="text-muted">Inspecciones con PNC</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: DISTRIBUCIÓN DE FOLIOS -->
            <div class="mb-5">
                <h6 class="text-warning fw-bold mb-3" style="border-bottom: 2px solid #ffc107; padding-bottom: 8px;">
                    <i class="fas fa-file-invoice me-2"></i>Distribución de Folios en PNC
                </h6>
                <div class="row g-3">
                    <!-- PNC con Folio -->
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-warning border-4">
                            <h3 class="text-warning mb-0" id="totalInspeccionesConFolio">0</h3>
                            <small class="text-muted">Inspecciones PNC con Folio</small>
                        </div>
                    </div>

                    <!-- PNC sin Folio -->
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-warning border-4">
                            <h3 class="text-warning mb-0" id="totalInspeccionesSinFolio">0</h3>
                            <small class="text-muted">Inspecciones PNC sin Folio</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 3: INDICADORES DE DESEMPEÑO -->
            <div>
                <h6 class="text-info fw-bold mb-3" style="border-bottom: 2px solid #0dcaf0; padding-bottom: 8px;">
                    <i class="fas fa-chart-line me-2"></i>Indicadores de Desempeño
                </h6>
                <div class="row g-3">
                    <!-- % Eficacia General -->
                    <div class="col-md-3">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                            <h3 class="mb-0 fw-bold text-success" id="porcentajeEficaciaInspecciones">0%</h3>
                            <small class="text-muted fw-bold">% Eficacia General</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(Sin PNC / Total)</small>
                        </div>
                    </div>

                    <!-- % Inspecciones con PNC -->
                    <div class="col-md-3">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border: 2px solid #dc3545;">
                            <h3 class="mb-0 fw-bold text-danger" id="porcentajeInspeccionesConPNC">0%</h3>
                            <small class="text-muted fw-bold">% Inspecciones con PNC</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(Con PNC / Total)</small>
                        </div>
                    </div>

                    <!-- % Con Folio vs PNC -->
                    <div class="col-md-3">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%); border: 2px solid #ffc107;">
                            <h3 class="mb-0 fw-bold text-warning" id="porcentajeInspeccionesConFolio">0%</h3>
                            <small class="text-muted fw-bold">% Con Folio vs PNC</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(PNC Folio / PNC Total)</small>
                        </div>
                    </div>

                    <!-- % Sin Folio vs PNC -->
                    <div class="col-md-3">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%); border: 2px solid #ffc107;">
                            <h3 class="mb-0 fw-bold text-warning" id="porcentajeInspeccionesSinFolio">0%</h3>
                            <small class="text-muted fw-bold">% Sin Folio vs PNC</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(PNC Sin Folio / PNC Total)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Cantidades -->
    <div class="card mb-4 shadow border-0">
        <div class="card-header bg-success text-white border-0">
            <div class="d-flex align-items-center">
                <i class="fas fa-cube me-2 fs-5"></i>
                <h5 class="mb-0 fw-bold">📦 Estadísticas de Cantidades</h5>
            </div>
        </div>
        <div class="card-body">
            <!-- SECCIÓN 1: RESUMEN GENERAL DE PRODUCTOS -->
            <div class="mb-5">
                <h6 class="text-success fw-bold mb-3" style="border-bottom: 2px solid #28a745; padding-bottom: 8px;">
                    <i class="fas fa-boxes me-2"></i>Resumen General de Productos
                </h6>
                <div class="row g-3">
                    <!-- Total Productos Inspeccionados -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-primary border-4">
                            <h3 class="text-primary mb-0" id="totalProductosInspeccionados">0</h3>
                            <small class="text-muted">Total Productos Inspeccionados</small>
                        </div>
                    </div>

                    <!-- Total Productos en PNC -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-danger border-4">
                            <h3 class="text-danger mb-0" id="totalProductosPNC">0</h3>
                            <small class="text-muted">Total Productos con PNC</small>
                        </div>
                    </div>

                    <!-- Total Productos Liberados -->
                    <div class="col-md-4">
                        <div class="stat-card text-center p-3 bg-light rounded border-start border-success border-4">
                            <h3 class="text-success mb-0" id="totalProductosLiberados">0</h3>
                            <small class="text-muted">Total Productos sin PNC</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: INDICADORES DE DESEMPEÑO DE PRODUCTOS -->
            <div class="mb-5">
                <h6 class="text-info fw-bold mb-3" style="border-bottom: 2px solid #0dcaf0; padding-bottom: 8px;">
                    <i class="fas fa-chart-pie me-2"></i>Indicadores de Desempeño General de Productos
                </h6>
                <div class="row g-3">
                    <!-- % Eficacia de Productos -->
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                            <h3 class="mb-0 fw-bold text-success" id="porcentajeEficaciaProductos">0%</h3>
                            <small class="text-muted fw-bold">% Eficacia de Productos</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(Total Productos sin PNC / Total Productos Inspeccionados)</small>
                        </div>
                    </div>

                    <!-- % Productos en PNC -->
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border: 2px solid #dc3545;">
                            <h3 class="mb-0 fw-bold text-danger" id="porcentajeProductosPNC">0%</h3>
                            <small class="text-muted fw-bold">% Productos con PNC</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">(Total Productos con PNC / Total Productos Inspeccionados)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 3: DESGLOSE POR TIPO -->
            <div class="mb-5">
                <h6 class="text-primary fw-bold mb-3" style="border-bottom: 2px solid #0d6efd; padding-bottom: 8px;">
                    <i class="fas fa-clipboard-list me-2"></i>Productos Inspeccionados
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 rounded mb-2" style="background: linear-gradient(135deg, #cfe2ff 0%, #b6d4fe 100%); border-left: 4px solid #0d6efd;">
                            <h3 class="text-primary mb-0" id="totalPiezasInspeccionadas">0</h3>
                            <small class="text-muted fw-bold">Piezas Inspeccionadas</small>
                        </div>
                        <div class="text-center p-2 rounded" style="background: linear-gradient(135deg, #e7f1ff 0%, #d4e7ff 100%); border: 1px solid #0d6efd;">
                            <small class="text-primary fw-bold" style="font-size: 0.8rem;" id="porcentajePiezasDelTotal">0%</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">del total de productos inspeccionados</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card text-center p-3 rounded mb-2" style="background: linear-gradient(135deg, #cfe2ff 0%, #b6d4fe 100%); border-left: 4px solid #0d6efd;">
                            <h3 class="text-primary mb-0" id="totalEnsambleInspeccionados">0</h3>
                            <small class="text-muted fw-bold">Ensambles Inspeccionados</small>
                        </div>
                        <div class="text-center p-2 rounded" style="background: linear-gradient(135deg, #e7f1ff 0%, #d4e7ff 100%); border: 1px solid #0d6efd;">
                            <small class="text-primary fw-bold" style="font-size: 0.8rem;" id="porcentajeEnsamblesDelTotal">0%</small>
                            <br>
                            <small class="text-muted" style="font-size: 0.7rem;">del total de productos inspeccionados</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 4: ANÁLISIS COMPARATIVO POR TIPO DE PRODUCTO -->
            <div>
                <h6 class="text-primary fw-bold mb-4" style="border-bottom: 3px solid #0d6efd; padding-bottom: 10px;">
                    <i class="fas fa-chart-bar me-2"></i>Análisis Comparativo por Tipo de Producto
                </h6>
                
                <div class="row g-4">
                    <!-- COLUMNA IZQUIERDA: PIEZAS -->
                    <div class="col-lg-6">
                        <div class="card border-primary" style="border-width: 2px !important;">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-cube me-2"></i>PIEZAS
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Total Piezas en PNC -->
                                <div class="mb-3">
                                    <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #ffe5e5 0%, #ffd4d4 100%); border: 2px solid #dc3545;">
                                        <h3 class="text-danger fw-bold mb-0" id="totalPiezasEnPNC">0</h3>
                                        <small class="text-muted fw-bold">Total Piezas con PNC</small>
                                    </div>
                                </div>

                                <!-- Desglose PNC Piezas -->
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="stat-card text-center p-2 rounded mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border-left: 3px solid #dc3545;">
                                            <h5 class="text-danger mb-0" id="totalPiezasConPNCsinFolio">0</h5>
                                            <small class="text-muted fw-bold" style="font-size: 0.75rem;">Sin Folio</small>
                                        </div>
                                        
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card text-center p-2 rounded mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border-left: 3px solid #dc3545;">
                                            <h5 class="text-danger mb-0" id="totalPiezasConPNCconFolio">0</h5>
                                            <small class="text-muted fw-bold" style="font-size: 0.75rem;">Con Folio</small>
                                        </div>
                                        
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Total Piezas Liberadas -->
                                <div class="mb-3">
                                    <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                                        <h3 class="text-success fw-bold mb-0" id="totalPiezasLiberadas">0</h3>
                                        <small class="text-muted fw-bold">Total Piezas sin PNC</small>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Eficacia Piezas -->
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="stat-card text-center p-3 rounded border-2 mb-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                                            <h4 class="mb-0 fw-bold text-success" id="porcentajeEficaciaPiezas">0%</h4>
                                            <small class="text-muted fw-bold">% Eficacia</small>
                                            <br>
                                            <small class="text-muted" style="font-size: 0.65rem;">(Total de Piezas sin PNC / Total de Piezas inspeccionadas)</small>
                                        </div>
                                        
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card text-center p-3 rounded border-2 mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border: 2px solid #dc3545;">
                                            <h4 class="mb-0 fw-bold text-danger" id="porcentajeIneficaciaPiezas">0%</h4>
                                            <small class="text-muted fw-bold">% Ineficacia</small>
                                            <br>
                                            <small class="text-muted" style="font-size: 0.65rem;">(Total de Piezas con PNC / Total de Piezas inspeccionadas)</small>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COLUMNA DERECHA: ENSAMBLES -->
                    <div class="col-lg-6">
                        <div class="card border-primary" style="border-width: 2px !important;">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-cogs me-2"></i>ENSAMBLES
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Total Ensambles en PNC -->
                                <div class="mb-3">
                                    <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #ffe5e5 0%, #ffd4d4 100%); border: 2px solid #dc3545;">
                                        <h3 class="text-danger fw-bold mb-0" id="totalEnsambleEnPNC">0</h3>
                                        <small class="text-muted fw-bold">Total Ensambles con PNC</small>
                                    </div>
                                </div>

                                <!-- Desglose PNC Ensambles -->
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="stat-card text-center p-2 rounded mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border-left: 3px solid #dc3545;">
                                            <h5 class="text-danger mb-0" id="totalEnsambleConPNCsinFolio">0</h5>
                                            <small class="text-muted fw-bold" style="font-size: 0.75rem;">Sin Folio</small>
                                        </div>
                                        
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card text-center p-2 rounded mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border-left: 3px solid #dc3545;">
                                            <h5 class="text-danger mb-0" id="totalEnsambleConPNCconFolio">0</h5>
                                            <small class="text-muted fw-bold" style="font-size: 0.75rem;">Con Folio</small>
                                        </div>
                                        
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Total Ensambles Liberados -->
                                <div class="mb-3">
                                    <div class="stat-card text-center p-3 rounded border-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                                        <h3 class="text-success fw-bold mb-0" id="totalEnsambleLiberado">0</h3>
                                        <small class="text-muted fw-bold">Total Ensambles sin PNC</small>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Eficacia Ensambles -->
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="stat-card text-center p-3 rounded border-2 mb-2" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745;">
                                            <h4 class="mb-0 fw-bold text-success" id="porcentajeEficaciaEnsambles">0%</h4>
                                            <small class="text-muted fw-bold">% Eficacia</small>
                                            <br>
                                            <small class="text-muted" style="font-size: 0.65rem;">(Total de Ensambles sin PNC / Total de Ensambles inspeccionados)</small>
                                        </div>
                                        
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card text-center p-3 rounded border-2 mb-2" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); border: 2px solid #dc3545;">
                                            <h4 class="mb-0 fw-bold text-danger" id="porcentajeIneficaciaEnsambles">0%</h4>
                                            <small class="text-muted fw-bold">% Ineficacia</small>
                                            <br>
                                            <small class="text-muted" style="font-size: 0.65rem;">(Total de Ensambles con PNC / Total de Ensambles inspeccionados)</small>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Aquí irá el contenido de resultados -->
    <div id="contenedorResultados">
        <!-- Los resultados se cargarán aquí dinámicamente -->
    </div>

    <!-- Tabla de Folios de PNC -->
    <!-- Tabla de Folios de PNC -->
    <div class="folios-container">
        <!-- Header -->
        <div class="folios-header">
            <div>
                <i class="fas fa-file-invoice me-2"></i>
                <span>Folios de Producto No Conforme (PNC)</span>
            </div>
            <div class="folios-badge">
                Total: <strong id="totalFoliosCount">0</strong> folios
            </div>
        </div>

        <!-- Tabla con scroll -->
        <div class="table-wrapper">
            <table class="folios-table">
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th class="col-id">ID Insp.</th>
                        <th class="col-folio">Folio</th>
                        <th class="col-area">Área</th>
                        <th class="col-numero">Número</th>
                        <th class="col-accion">Acción</th>
                        <th class="col-proceso-origen">Proceso que genera</th>
                        <th class="col-descripcion">Descripción</th>
                        <th class="col-fecha-registro">Fecha Registro</th>
                        <th class="col-fecha-inspeccion">F. Inspección</th>
                        <th class="col-gic-ib">GIC-IB</th>
                        <th class="col-proceso">Proceso</th>
                        <th class="col-inspector">Inspector</th>
                    </tr>
                </thead>
                <tbody id="tablaFoliosBody">
                    <tr>
                        <td colspan="13">
                            <div class="empty-message">
                                <i class="fas fa-inbox"></i>
                                <p>Cargando folios...</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="modules/producto_no_conforme/producto_no_conforme.js"></script>