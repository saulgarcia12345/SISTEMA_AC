// ============================================================================
// VARIABLES GLOBALES
// ============================================================================
let vistaActual = 'inspector';
let datosInspectoresGlobal = [];
let datosSoldadoresGlobal = [];

// ============================================================================
// INICIALIZACIÓN
// ============================================================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 Módulo de Evaluación Iniciado');
    cargarVista('inspector');
});

// ============================================================================
// NAVEGACIÓN ENTRE VISTAS
// ============================================================================
function cambiarVista(vista) {
    vistaActual = vista;
    
    // Ocultar todas las vistas
    document.querySelectorAll('.vista-contenido').forEach(v => v.style.display = 'none');
    
    // Actualizar botones
    document.getElementById('btnInspector').className = 'btn btn-outline-primary btn-lg';
    document.getElementById('btnSoldador').className = 'btn btn-outline-warning btn-lg';
    
    if (vista === 'inspector') {
        document.getElementById('vista-inspector').style.display = 'block';
        document.getElementById('btnInspector').className = 'btn btn-primary btn-lg shadow-sm';
        cargarVista('inspector');
    } else {
        document.getElementById('vista-soldador').style.display = 'block';
        document.getElementById('btnSoldador').className = 'btn btn-warning btn-lg shadow-sm';
        cargarVista('soldador');
    }
}

function cargarVista(vista) {
    if (vista === 'inspector') {
        cargarListaInspectores();
        cargarTablaInspectores();
    } else {
        cargarListaSoldadores();
        cargarTablaSoldadores();
    }
}

// ============================================================================
// EVALUACIÓN DE INSPECTORES
// ============================================================================

function cargarListaInspectores() {
    const select = document.getElementById('filtroInspector');
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_lista_inspectores'
    })
    .then(res => res.json())
    .then(data => {
        select.innerHTML = '<option value="">Todos los Inspectores</option>';
        data.forEach(item => {
            if (item.inspector_nombre) {
                select.innerHTML += `<option value="${escapeHtml(item.inspector_id)}">${escapeHtml(item.inspector_nombre)}</option>`;
            }
        });
    })
    .catch(err => console.error('❌ Error cargando inspectores:', err));
}

function aplicarFiltrosInspector() {
    cargarTablaInspectores();
}

function limpiarFiltrosInspector() {
    document.getElementById('filtroInspector').value = '';
    document.getElementById('fechaInicioInspector').value = '';
    document.getElementById('fechaFinInspector').value = '';
    cargarTablaInspectores();
}

function cargarTablaInspectores() {
    const tbody = document.getElementById('tablaInspectores');
    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-3 text-muted">Cargando datos de inspectores...</p>
            </td>
        </tr>
    `;
    
    const formData = new FormData();
    formData.append('accion', 'obtener_metricas_inspectores');
    formData.append('filtro_inspector', document.getElementById('filtroInspector').value);
    formData.append('fecha_inicio', document.getElementById('fechaInicioInspector').value);
    formData.append('fecha_fin', document.getElementById('fechaFinInspector').value);
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        datosInspectoresGlobal = data;
        document.getElementById('contadorInspectores').textContent = data.length;
        
        if (!data || data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            No se encontraron datos con los filtros aplicados
                        </div>
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        data.forEach((inspector, index) => {
            const eficacia = parseFloat(inspector.porcentaje_eficacia) || 0;
            const colorEficacia = eficacia >= 95 ? 'success' : eficacia >= 85 ? 'warning' : 'danger';
            
            const incidencias = parseInt(inspector.total_incidencias) || 0;
            const colorIncidencias = incidencias === 0 ? 'success' : incidencias <= 3 ? 'warning' : 'danger';
            
            html += `
                <tr onclick="verDetalleInspector(${inspector.inspector_id})">
                    <td class="text-center fw-bold">${index + 1}</td>
                    <td><strong>${escapeHtml(inspector.inspector_nombre)}</strong></td>
                    <td class="text-center">
                        <span class="badge bg-primary fs-6">${inspector.total_inspecciones}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info fs-6">${inspector.piezas_inspeccionadas || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info fs-6">${inspector.ensambles_inspeccionados || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark fs-6">${inspector.inspecciones_soldadura || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark fs-6">${inspector.ensambles_soldadura || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-${colorIncidencias} fs-6">
                            <i class="fas fa-exclamation-triangle me-1"></i>${incidencias}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-${colorEficacia} fs-6">${eficacia.toFixed(2)}%</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-primary" onclick="event.stopPropagation(); verDetalleInspector(${inspector.inspector_id})">
                            <i class="fas fa-eye me-1"></i>Ver
                        </button>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    })
    .catch(err => {
        console.error('❌ Error:', err);
        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="text-center text-danger py-5">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar los datos
                </td>
            </tr>
        `;
    });
}

function verDetalleInspector(inspectorId) {
    console.log('Ver detalle del inspector:', inspectorId);
    alert('Funcionalidad en desarrollo: Detalle del inspector ID ' + inspectorId);
}

function exportarInspectoresExcel() {
    if (!datosInspectoresGlobal || datosInspectoresGlobal.length === 0) {
        alert('No hay datos para exportar');
        return;
    }
    alert('Funcionalidad en desarrollo: Exportar ' + datosInspectoresGlobal.length + ' registros');
}

// ============================================================================
// EVALUACIÓN DE SOLDADORES - IMPLEMENTACIÓN COMPLETA
// ============================================================================

function cargarListaSoldadores() {
    const select = document.getElementById('filtroSoldador');
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_lista_soldadores'
    })
    .then(res => res.json())
    .then(data => {
        select.innerHTML = '<option value="">Todos los Soldadores</option>';
        data.forEach(item => {
            if (item.soldador_nombre) {
                select.innerHTML += `<option value="${escapeHtml(item.soldador_id)}">${escapeHtml(item.soldador_nombre)} - ${escapeHtml(item.numero_soldador)}</option>`;
            }
        });
    })
    .catch(err => console.error('❌ Error cargando soldadores:', err));
}

function aplicarFiltrosSoldador() {
    cargarTablaSoldadores();
}

function limpiarFiltrosSoldador() {
    document.getElementById('filtroSoldador').value = '';
    document.getElementById('filtroEnsambleSoldador').value = '';
    document.getElementById('fechaInicioSoldador').value = '';
    document.getElementById('fechaFinSoldador').value = '';
    cargarTablaSoldadores();
}

function cargarTablaSoldadores() {
    const tbody = document.getElementById('tablaSoldadores');
    tbody.innerHTML = `
        <tr>
            <td colspan="9" class="text-center py-5">
                <div class="spinner-border text-warning" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-3 text-muted">Cargando datos de soldadores...</p>
            </td>
        </tr>
    `;
    
    const formData = new FormData();
    formData.append('accion', 'obtener_metricas_soldadores');
    formData.append('filtro_soldador', document.getElementById('filtroSoldador').value);
    formData.append('filtro_ensamble', document.getElementById('filtroEnsambleSoldador').value);
    formData.append('fecha_inicio', document.getElementById('fechaInicioSoldador').value);
    formData.append('fecha_fin', document.getElementById('fechaFinSoldador').value);
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        datosSoldadoresGlobal = data;
        document.getElementById('contadorSoldadores').textContent = data.length;
        
        if (!data || data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            No se encontraron datos con los filtros aplicados
                        </div>
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        data.forEach((soldador, index) => {
            const calidad = parseFloat(soldador.porcentaje_calidad) || 0;
            const colorCalidad = calidad >= 95 ? 'success' : calidad >= 85 ? 'warning' : 'danger';
            
            // Color para discontinuidades
            const discontinuidades = parseInt(soldador.inspecciones_con_discontinuidades) || 0;
            const colorDiscontinuidades = discontinuidades === 0 ? 'success' : discontinuidades <= 2 ? 'warning' : 'danger';
            
            html += `
                <tr onclick="verDetalleSoldador(${soldador.soldador_id})" style="cursor: pointer;">
                    <td class="text-center fw-bold">${index + 1}</td>
                    <td><strong>${escapeHtml(soldador.soldador_nombre)}</strong></td>
                    <td class="text-center">
                        <span class="badge bg-secondary">${escapeHtml(soldador.numero_soldador)}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info">${escapeHtml(soldador.ensamble || 'N/A')}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-primary fs-6">${soldador.total_inspecciones}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark fs-6">${soldador.piezas_soldadas || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-success fs-6">${soldador.ensambles_liberados || 0}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-${colorDiscontinuidades} fs-6">
                            <i class="fas fa-exclamation-circle me-1"></i>${discontinuidades}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-${colorCalidad} fs-6">${calidad.toFixed(2)}%</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning" onclick="event.stopPropagation(); verDetalleSoldador(${soldador.soldador_id})">
                            <i class="fas fa-eye me-1"></i>Ver
                        </button>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    })
    .catch(err => {
        console.error('❌ Error:', err);
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-danger py-5">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar los datos
                </td>
            </tr>
        `;
    });
}

function verDetalleSoldador(soldadorId) {
    console.log('📊 Cargando detalle del soldador:', soldadorId);
    
    const formData = new FormData();
    formData.append('accion', 'obtener_detalle_soldador');
    formData.append('soldador_id', soldadorId);
    formData.append('fecha_inicio', document.getElementById('fechaInicioSoldador').value);
    formData.append('fecha_fin', document.getElementById('fechaFinSoldador').value);
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (!response.exito) {
            alert('Error: ' + response.mensaje);
            return;
        }
        
        const soldador = response.datos;
        mostrarModalDetalleSoldador(soldador, soldadorId);
    })
    .catch(err => {
        console.error('❌ Error:', err);
        alert('Error al cargar los detalles del soldador');
    });
}

function mostrarModalDetalleSoldador(soldador, soldadorId) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetalleSoldador'));
    const contenido = document.getElementById('modalDetalleSoldadorContenido');
    
    const calidad = parseFloat(soldador.porcentaje_calidad) || 0;
    const colorCalidad = calidad >= 95 ? 'success' : calidad >= 85 ? 'warning' : 'danger';
    
    let html = `
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-3 text-muted">
                            <i class="fas fa-user-tie me-2"></i>Información General
                        </h6>
                        <p class="mb-2"><strong>Nombre:</strong> ${escapeHtml(soldador.soldador_nombre)}</p>
                        <p class="mb-2"><strong>Número:</strong> <span class="badge bg-secondary">${escapeHtml(soldador.numero_soldador)}</span></p>
                        <p class="mb-2"><strong>Ensamble:</strong> <span class="badge bg-info">${escapeHtml(soldador.ensamble || 'N/A')}</span></p>
                        <p class="mb-2"><strong>Empresa:</strong> ${escapeHtml(soldador.empresa || 'N/A')}</p>
                        <p class="mb-2"><strong>Procesos:</strong> ${escapeHtml(soldador.procesos_soldadura || 'N/A')}</p>
                        <p class="mb-0"><strong>Certificación:</strong> 
                            <span class="badge ${soldador.certificado === 'CERTIFICADO' ? 'bg-success' : 'bg-secondary'}">
                                ${escapeHtml(soldador.certificado || 'N/A')}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-3 text-muted">
                            <i class="fas fa-chart-bar me-2"></i>Métricas de Desempeño
                        </h6>
                        <div class="row text-center mb-3">
                            <div class="col-6 mb-2">
                                <div class="p-2 bg-light rounded">
                                    <h3 class="text-primary mb-0">${soldador.total_inspecciones}</h3>
                                    <small class="text-muted">Inspecciones</small>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="p-2 bg-light rounded">
                                    <h3 class="text-warning mb-0">${soldador.total_ensambles_soldados}</h3>
                                    <small class="text-muted">Ensambles</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <h3 class="text-success mb-0">${soldador.ensambles_liberados}</h3>
                                    <small class="text-muted">Liberados</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <h3 class="text-danger mb-0">${soldador.ensambles_rechazados}</h3>
                                    <small class="text-muted">Rechazados</small>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-${colorCalidad} mb-0 text-center">
                            <h4 class="mb-0">
                                <i class="fas fa-chart-line me-2"></i>${calidad.toFixed(2)}%
                            </h4>
                            <small>Porcentaje de Calidad</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tabs de información adicional -->
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDiscontinuidades" type="button">
                    <i class="fas fa-exclamation-triangle me-1"></i>Discontinuidades
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHistorial" type="button">
                    <i class="fas fa-history me-1"></i>Historial
                </button>
            </li>
        </ul>
        
        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabDiscontinuidades">
                <div id="contenidoDiscontinuidades">
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status"></div>
                        <p class="mt-2 text-muted">Cargando discontinuidades...</p>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tabHistorial">
                <div id="contenidoHistorial">
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status"></div>
                        <p class="mt-2 text-muted">Cargando historial...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    contenido.innerHTML = html;
    modal.show();
    
    // Cargar discontinuidades
    cargarDiscontinuidadesSoldador(soldadorId);
    
    // Cargar historial cuando se active el tab
    document.querySelector('[data-bs-target="#tabHistorial"]').addEventListener('shown.bs.tab', () => {
        cargarHistorialSoldador(soldadorId);
    }, {once: true});
}

function cargarDiscontinuidadesSoldador(soldadorId) {
    const contenedor = document.getElementById('contenidoDiscontinuidades');
    
    const formData = new FormData();
    formData.append('accion', 'obtener_discontinuidades_soldador');
    formData.append('soldador_id', soldadorId);
    formData.append('fecha_inicio', document.getElementById('fechaInicioSoldador').value);
    formData.append('fecha_fin', document.getElementById('fechaFinSoldador').value);
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (!data.conteo || Object.keys(data.conteo).length === 0) {
            contenedor.innerHTML = `
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle me-2"></i>
                    No se han registrado discontinuidades para este soldador
                </div>
            `;
            return;
        }
        
        // Crear gráfico de discontinuidades
        let html = `
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Resumen de Discontinuidades</h6>
                </div>
                <div class="card-body">
                    <div class="row">
        `;
        
        // Ordenar por cantidad descendente
        const discontinuidadesOrdenadas = Object.entries(data.conteo)
            .sort((a, b) => b[1] - a[1]);
        
        discontinuidadesOrdenadas.forEach(([tipo, cantidad]) => {
            const porcentaje = (cantidad / data.detalle.length * 100).toFixed(1);
            html += `
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card border-warning h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title text-warning">${escapeHtml(tipo)}</h5>
                            <h2 class="text-danger mb-2">${cantidad}</h2>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-danger" style="width: ${porcentaje}%"></div>
                            </div>
                            <small class="text-muted">${porcentaje}% del total</small>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += `
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-list me-2"></i>Detalle de Inspecciones con Discontinuidades</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Subcategoría</th>
                                    <th class="text-center">Cantidad</th>
                                    <th>Discontinuidades</th>
                                    <th class="text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
        `;
        
        data.detalle.forEach(item => {
            const estado = item.soldadura_cumple === 'si' ? 
                '<span class="badge bg-success">Aprobado</span>' : 
                '<span class="badge bg-danger">Rechazado</span>';
            
            html += `
                <tr>
                    <td>${item.fecha}</td>
                    <td>${escapeHtml(item.subcategoria)}</td>
                    <td class="text-center">${item.cantidad}</td>
                    <td>
                        ${item.discontinuidades.map(d => `<span class="badge bg-warning text-dark me-1">${escapeHtml(d)}</span>`).join('')}
                    </td>
                    <td class="text-center">${estado}</td>
                </tr>
            `;
        });
        
        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
        
        contenedor.innerHTML = html;
    })
    .catch(err => {
        console.error('❌ Error:', err);
        contenedor.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar las discontinuidades
            </div>
        `;
    });
}

function cargarHistorialSoldador(soldadorId) {
    const contenedor = document.getElementById('contenidoHistorial');
    
    const formData = new FormData();
    formData.append('accion', 'obtener_historial_soldaduras');
    formData.append('soldador_id', soldadorId);
    formData.append('fecha_inicio', document.getElementById('fechaInicioSoldador').value);
    formData.append('fecha_fin', document.getElementById('fechaFinSoldador').value);
    formData.append('limite', 100);
    
    fetch('modules/evaluacion/EvaluacionController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (!data || data.length === 0) {
            contenedor.innerHTML = `
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    No se encontró historial de soldaduras
                </div>
            `;
            return;
        }
        
        let html = `
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark sticky-top">
                        <tr>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Inspector</th>
                            <th>Subcategoría</th>
                            <th>Ensamble</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-center">Liberado</th>
                            <th class="text-center">PNC</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        data.forEach(item => {
            const estado = item.soldadura_cumple === 'si' ? 
                '<span class="badge bg-success">Aprobado</span>' : 
                item.soldadura_cumple === 'no' ?
                '<span class="badge bg-danger">Rechazado</span>' :
                '<span class="badge bg-secondary">N/A</span>';
            
            const discontinuidadesBadges = item.discontinuidades && item.discontinuidades.length > 0 ?
                item.discontinuidades.map(d => `<span class="badge bg-warning text-dark me-1 mb-1">${escapeHtml(d)}</span>`).join('') :
                '<span class="text-muted">Sin discontinuidades</span>';
            
            html += `
                <tr>
                    <td>${item.fecha}</td>
                    <td>${item.hora_inicio} - ${item.hora_fin}</td>
                    <td>${escapeHtml(item.inspector_nombre)}</td>
                    <td>${escapeHtml(item.subcategoria)}</td>
                    <td>${escapeHtml(item.ensamble || 'N/A')}</td>
                    <td class="text-center">${item.cantidad}</td>
                    <td class="text-center">${item.cantidad_liberado}</td>
                    <td class="text-center">${item.cantidad_pnc}</td>
                    <td class="text-center">${estado}</td>
                </tr>
                ${item.discontinuidades && item.discontinuidades.length > 0 ? `
                <tr class="table-light">
                    <td colspan="9" class="small">
                        <strong>Discontinuidades:</strong> ${discontinuidadesBadges}
                    </td>
                </tr>
                ` : ''}
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        contenedor.innerHTML = html;
    })
    .catch(err => {
        console.error('❌ Error:', err);
        contenedor.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar el historial
            </div>
        `;
    });
}

function exportarSoldadoresExcel() {
    if (!datosSoldadoresGlobal || datosSoldadoresGlobal.length === 0) {
        alert('No hay datos para exportar');
        return;
    }
    alert('Funcionalidad en desarrollo: Exportar ' + datosSoldadoresGlobal.length + ' registros');
}

// ============================================================================
// FUNCIONES AUXILIARES
// ============================================================================

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}