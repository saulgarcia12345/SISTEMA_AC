// ============================================================================
// VARIABLES GLOBALES
// ============================================================================
let vistaActual = 'general';

// ============================================================================
// INICIALIZACIÓN
// ============================================================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 Sistema PNC Iniciado');
    
    // Cargar datos iniciales
    cargarFiltros();
    cargarResumenGeneral();
    
    // Event listener para cambio de GIC
    const filtroGIC = document.getElementById('filtroGIC');
    if (filtroGIC) {
        filtroGIC.addEventListener('change', cargarIBs);
    }
});

// ============================================================================
// CARGAR FILTROS
// ============================================================================

/**
 * Cargar todos los filtros
 */
function cargarFiltros() {
    cargarGICs();
    cargarInspectores();
    cargarProcesos();
    cargarProcesosOrigen(); // Agregar esta línea
}

/**
 * Cargar GICs
 */
function cargarGICs() {
    const select = document.getElementById('filtroGIC');
    if (!select) return;
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_gics_sin_folio'
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 GICs cargados:', data);
        select.innerHTML = '<option value="">Todos los GICs</option>';
        if (Array.isArray(data)) {
            data.forEach(item => {
                const gic = item.gic || item.GIC || '';
                if (gic) {
                    select.innerHTML += `<option value="${escapeHtml(gic)}">${escapeHtml(gic)}</option>`;
                }
            });
        }
    })
    .catch(err => console.error('❌ Error cargando GICs:', err));
}

/**
 * Cargar IBs cuando cambie el GIC
 */
function cargarIBs() {
    const gic = document.getElementById('filtroGIC')?.value || '';
    const selectIB = document.getElementById('filtroIB');
    if (!selectIB) return;
    
    selectIB.innerHTML = '<option value="">⏳ Cargando...</option>';
    
    if (!gic) {
        fetch('modules/producto_no_conforme/PNCController.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'accion=obtener_todos_ibs_sin_folio'
        })
        .then(res => res.json())
        .then(data => {
            console.log('📊 IBs cargados (todos):', data);
            selectIB.innerHTML = '<option value="">Todos los IBs</option>';
            if (Array.isArray(data)) {
                data.forEach(item => {
                    const ib = item.ib || item.IB || '';
                    if (ib) {
                        selectIB.innerHTML += `<option value="${escapeHtml(ib)}">${escapeHtml(ib)}</option>`;
                    }
                });
            }
        })
        .catch(err => {
            console.error('❌ Error cargando IBs:', err);
            selectIB.innerHTML = '<option value="">Error al cargar IBs</option>';
        });
    } else {
        const formData = new FormData();
        formData.append('accion', 'obtener_ibs_por_gic_sin_folio');
        formData.append('gic', gic);
        
        fetch('modules/producto_no_conforme/PNCController.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            console.log('📊 IBs cargados para GIC:', data);
            selectIB.innerHTML = '<option value="">Todos los IBs</option>';
            if (Array.isArray(data)) {
                data.forEach(item => {
                    const ib = item.ib || item.IB || '';
                    if (ib) {
                        selectIB.innerHTML += `<option value="${escapeHtml(ib)}">${escapeHtml(ib)}</option>`;
                    }
                });
            }
        })
        .catch(err => {
            console.error('❌ Error cargando IBs:', err);
            selectIB.innerHTML = '<option value="">Error al cargar IBs</option>';
        });
    }
}

/**
 * Cargar Inspectores
 */
function cargarInspectores() {
    const select = document.getElementById('filtroInspector');
    if (!select) return;
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_inspectores'
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Inspectores cargados:', data);
        select.innerHTML = '<option value="">Todos los Inspectores</option>';
        if (Array.isArray(data)) {
            data.forEach(item => {
                const nombre = item.inspector_nombre || item.alias || '';
                if (nombre) {
                    select.innerHTML += `<option value="${escapeHtml(nombre)}">${escapeHtml(nombre)}</option>`;
                }
            });
        }
    })
    .catch(err => console.error('❌ Error cargando Inspectores:', err));
}

/**
 * Cargar Procesos
 */
function cargarProcesos() {
    const select = document.getElementById('filtroProceso');
    if (!select) return;
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_procesos'
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Procesos cargados:', data);
        select.innerHTML = '<option value="">Todos los Procesos</option>';
        if (Array.isArray(data)) {
            data.forEach(item => {
                const proceso = item.proceso || item.PROCESO || '';
                if (proceso) {
                    select.innerHTML += `<option value="${escapeHtml(proceso)}">${escapeHtml(proceso)}</option>`;
                }
            });
        }
    })
    .catch(err => console.error('❌ Error cargando Procesos:', err));
}

/**
 * Cargar Procesos Origen con checkboxes en dropdown
 */
function cargarProcesosOrigen() {
    const contenedor = document.getElementById('contenedorCheckboxesProcesos');
    if (!contenedor) return;
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=obtener_procesos_origen'
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Procesos Origen cargados:', data);
        contenedor.innerHTML = '';
        
        if (Array.isArray(data) && data.length > 0) {
            data.forEach((item, index) => {
                const proceso = item.folio_proceso_origen || '';
                if (proceso) {
                    const div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = `
                        <input class="form-check-input checkbox-proceso-origen" 
                               type="checkbox" 
                               value="${escapeHtml(proceso)}" 
                               id="checkProceso${index}"
                               disabled>
                        <label class="form-check-label" for="checkProceso${index}">
                            ${escapeHtml(proceso)}
                        </label>
                    `;
                    contenedor.appendChild(div);
                }
            });
            
            // Event listener para "Todos"
            const checkTodos = document.getElementById('checkTodosProcesos');
            if (checkTodos) {
                checkTodos.addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('.checkbox-proceso-origen');
                    if (this.checked) {
                        // Si "Todos" se marca, desmarcar y deshabilitar todos los demás
                        checkboxes.forEach(cb => {
                            cb.checked = false;
                            cb.disabled = true;
                        });
                    } else {
                        // Si "Todos" se desmarca, habilitar todos los demás
                        checkboxes.forEach(cb => {
                            cb.disabled = false;
                        });
                    }
                    actualizarTextoProcesoOrigen();
                });
            }
            
            // Event listeners para checkboxes individuales
            const checkboxesProcesos = document.querySelectorAll('.checkbox-proceso-origen');
            checkboxesProcesos.forEach(cb => {
                cb.addEventListener('change', function() {
                    const checkTodos = document.getElementById('checkTodosProcesos');
                    // Si se marca cualquier checkbox individual, desmarcar "Todos"
                    if (this.checked && checkTodos) {
                        checkTodos.checked = false;
                    }
                    // Si se desmarcan todos, volver a marcar "Todos"
                    const algunoMarcado = Array.from(checkboxesProcesos).some(c => c.checked);
                    if (!algunoMarcado && checkTodos) {
                        checkTodos.checked = true;
                        checkboxesProcesos.forEach(c => c.disabled = true);
                    }
                    actualizarTextoProcesoOrigen();
                });
            });
        } else {
            contenedor.innerHTML = '<p class="text-muted text-center mb-0">No hay procesos origen disponibles</p>';
        }
    })
    .catch(err => {
        console.error('❌ Error cargando Procesos Origen:', err);
        contenedor.innerHTML = '<p class="text-danger text-center mb-0">Error al cargar procesos</p>';
    });
}
/**
 * Actualizar estado visual del filtro Proceso Origen
 */
function actualizarTextoProcesoOrigen() {
    const checkTodos = document.getElementById('checkTodosProcesos');
    const checkboxesProcesos = document.querySelectorAll('.checkbox-proceso-origen:checked');
    
    if (!checkTodos) return;
    
    // Solo para logging, no hay elemento de texto que actualizar
    console.log('Procesos seleccionados:', checkTodos.checked ? 'Todos' : checkboxesProcesos.length + ' seleccionados');
}
// ============================================================================
// CARGAR RESUMEN CON FILTROS
// ============================================================================

/**
 * Cargar resumen general de PNC con filtros aplicados
 */
function cargarResumenGeneral() {
    const filtroGIC = document.getElementById('filtroGIC')?.value || '';
    const filtroIB = document.getElementById('filtroIB')?.value || '';
    const fechaInicio = document.getElementById('fechaInicio')?.value || '';
    const fechaFin = document.getElementById('fechaFin')?.value || '';
    const filtroInspector = document.getElementById('filtroInspector')?.value || '';
    const filtroProceso = document.getElementById('filtroProceso')?.value || '';
    const checkTodos = document.getElementById('checkTodosProcesos');
    let filtroProcesoOrigen = [];

    if (checkTodos && checkTodos.checked) {
        // Si "Todos" está marcado, no filtrar por proceso origen
        filtroProcesoOrigen = [];
    } else {
        // Si no, obtener los seleccionados
        const checkboxesProcesos = document.querySelectorAll('.checkbox-proceso-origen:checked');
        filtroProcesoOrigen = Array.from(checkboxesProcesos).map(cb => cb.value);
    }
    console.log('🔍 Buscando con filtros:', {
        gic: filtroGIC,
        ib: filtroIB,
        fechaInicio,
        fechaFin,
        inspector: filtroInspector,
        proceso: filtroProceso
    });
    
    const formData = new FormData();
    formData.append('accion', 'obtener_resumen_general_pnc');
    formData.append('filtro_gic', filtroGIC);
    formData.append('filtro_ib', filtroIB);
    formData.append('fecha_inicio', fechaInicio);
    formData.append('fecha_fin', fechaFin);
    formData.append('filtro_inspector', filtroInspector);
    formData.append('filtro_proceso', filtroProceso);

    // Agregar cada proceso origen como un elemento separado del array
    filtroProcesoOrigen.forEach((proceso, index) => {
        formData.append(`filtro_proceso_origen[${index}]`, proceso);
    });
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Datos recibidos:', data);
        actualizarEstadisticas(data);
        
        // Cargar también los folios
        cargarFoliosPNC();
    })
    .catch(err => console.error('❌ Error cargando resumen general:', err));
}

/**
 * Actualizar todas las estadísticas en la vista
 */
function actualizarEstadisticas(data) {
    if (!data) {
        console.error('❌ No se recibieron datos');
        return;
    }
    
    // ========== ESTADÍSTICAS DE IBs Y GICs ==========
    const totalIBs = parseInt(data.total_ibs) || 0;
    const totalGICs = parseInt(data.total_gics) || 0;
    const totalIBsConPNC = parseInt(data.total_ibs_con_pnc) || 0;
    const totalGICsConPNC = parseInt(data.total_gics_con_pnc) || 0;
    
    setTextContent('totalIBsRegistrados', totalIBs);
    setTextContent('totalGICsRegistrados', totalGICs);
    setTextContent('totalIBsConPNC', totalIBsConPNC);
    setTextContent('totalGICsConPNC', totalGICsConPNC);
    
    // ========== ESTADÍSTICAS DE INSPECCIONES ==========
    const totalInsp = parseInt(data.total_inspecciones) || 0;
    const conPNC = parseInt(data.inspecciones_con_pnc) || 0;
    const sinPNC = totalInsp - conPNC;

    const conFolio = parseInt(data.inspecciones_pnc_con_folio) || 0;
    const sinFolio = parseInt(data.inspecciones_pnc_sin_folio) || 0;

    setTextContent('totalInspecciones', totalInsp);
    setTextContent('totalInspeccionesCorrectas', sinPNC);
    setTextContent('totalInspeccionesConPNC', conPNC);
    setTextContent('totalInspeccionesConFolio', conFolio);
    setTextContent('totalInspeccionesSinFolio', sinFolio);

    const eficaciaGeneral = totalInsp > 0 ? (sinPNC / totalInsp * 100) : 0;
    setTextContent('porcentajeEficaciaInspecciones', eficaciaGeneral.toFixed(2) + '%');

    const pctConPNC = totalInsp > 0 ? (conPNC / totalInsp * 100) : 0;
    setTextContent('porcentajeInspeccionesConPNC', pctConPNC.toFixed(2) + '%');

    const pctConFolio = totalInsp > 0 ? (conFolio / totalInsp * 100) : 0;
    const pctSinFolio = totalInsp > 0 ? (sinFolio / totalInsp * 100) : 0;

    setTextContent('porcentajeInspeccionesConFolio', pctConFolio.toFixed(2) + '%');
    setTextContent('porcentajeInspeccionesSinFolio', pctSinFolio.toFixed(2) + '%');
    
    // ========== PIEZAS ==========
    const totalPiezasInsp = parseInt(data.total_piezas_inspeccionadas) || 0;
    const totalPiezasPNC = parseInt(data.total_pnc_piezas) || 0;
    const totalPiezasLiberadas = parseInt(data.total_aprobadas_piezas) || 0;
    
    setTextContent('totalPiezasInspeccionadas', totalPiezasInsp);
    setTextContent('totalPiezasEnPNC', totalPiezasPNC);
    setTextContent('totalPiezasLiberadas', totalPiezasLiberadas);
    
    const piezasSinFolio = parseInt(data.piezas_pnc_sin_folio) || 0;
    const piezasConFolio = parseInt(data.piezas_pnc_con_folio) || 0;
    
    setTextContent('totalPiezasConPNCsinFolio', piezasSinFolio);
    setTextContent('totalPiezasConPNCconFolio', piezasConFolio);
    
    const pctPiezasSinFolio = totalPiezasInsp > 0 ? (piezasSinFolio / totalPiezasInsp * 100) : 0;
    const pctPiezasConFolio = totalPiezasInsp > 0 ? (piezasConFolio / totalPiezasInsp * 100) : 0;
    
    setTextContent('porcentajePiezasSinFolio', pctPiezasSinFolio.toFixed(2) + '%');
    setTextContent('porcentajePiezasConFolio', pctPiezasConFolio.toFixed(2) + '%');
    
    const eficaciaPiezas = totalPiezasInsp > 0 ? (totalPiezasLiberadas / totalPiezasInsp * 100) : 0;
    setTextContent('porcentajeEficaciaPiezas', eficaciaPiezas.toFixed(2) + '%');
    
    const ineficaciaPiezas = totalPiezasInsp > 0 ? (totalPiezasPNC / totalPiezasInsp * 100) : 0;
    setTextContent('porcentajeIneficaciaPiezas', ineficaciaPiezas.toFixed(2) + '%');
    
    // ========== ENSAMBLES ==========
    const totalEnsamblesInsp = parseInt(data.total_ensambles_inspeccionados) || 0;
    const totalEnsamblesPNC = parseInt(data.total_pnc_ensambles) || 0;
    const totalEnsamblesLiberados = parseInt(data.total_aprobadas_ensambles) || 0;
    
    setTextContent('totalEnsambleInspeccionados', totalEnsamblesInsp);
    setTextContent('totalEnsambleEnPNC', totalEnsamblesPNC);
    setTextContent('totalEnsambleLiberado', totalEnsamblesLiberados);
    
    const ensamblesSinFolio = parseInt(data.ensambles_pnc_sin_folio) || 0;
    const ensamblesConFolio = parseInt(data.ensambles_pnc_con_folio) || 0;
    
    setTextContent('totalEnsambleConPNCsinFolio', ensamblesSinFolio);
    setTextContent('totalEnsambleConPNCconFolio', ensamblesConFolio);
    
    const pctEnsamblesSinFolio = totalEnsamblesInsp > 0 ? (ensamblesSinFolio / totalEnsamblesInsp * 100) : 0;
    const pctEnsamblesConFolio = totalEnsamblesInsp > 0 ? (ensamblesConFolio / totalEnsamblesInsp * 100) : 0;
    
    setTextContent('porcentajeEnsamblesSinFolio', pctEnsamblesSinFolio.toFixed(2) + '%');
    setTextContent('porcentajeEnsamblesConFolio', pctEnsamblesConFolio.toFixed(2) + '%');
    
    const eficaciaEnsambles = totalEnsamblesInsp > 0 ? (totalEnsamblesLiberados / totalEnsamblesInsp * 100) : 0;
    setTextContent('porcentajeEficaciaEnsambles', eficaciaEnsambles.toFixed(2) + '%');
    
    const ineficaciaEnsambles = totalEnsamblesInsp > 0 ? (totalEnsamblesPNC / totalEnsamblesInsp * 100) : 0;
    setTextContent('porcentajeIneficaciaEnsambles', ineficaciaEnsambles.toFixed(2) + '%');
    
    // ========== RESUMEN GENERAL DE PRODUCTOS ==========
    const totalProductosInsp = totalPiezasInsp + totalEnsamblesInsp;
    const totalProductosPNC = totalPiezasPNC + totalEnsamblesPNC;
    const totalProductosLiberados = totalPiezasLiberadas + totalEnsamblesLiberados;

    setTextContent('totalProductosInspeccionados', totalProductosInsp);
    setTextContent('totalProductosPNC', totalProductosPNC);
    setTextContent('totalProductosLiberados', totalProductosLiberados);

    // % Eficacia de Productos (Liberados / Inspeccionados)
    const eficaciaProductos = totalProductosInsp > 0 ? (totalProductosLiberados / totalProductosInsp * 100) : 0;
    setTextContent('porcentajeEficaciaProductos', eficaciaProductos.toFixed(2) + '%');

    // % Productos en PNC (PNC / Inspeccionados)
    const pctProductosPNC = totalProductosInsp > 0 ? (totalProductosPNC / totalProductosInsp * 100) : 0;
    setTextContent('porcentajeProductosPNC', pctProductosPNC.toFixed(2) + '%');

    // ========== PORCENTAJES DEL TOTAL GENERAL ==========
    
    // Porcentaje de Piezas y Ensambles del total de productos
    const pctPiezasDelTotal = totalProductosInsp > 0 ? (totalPiezasInsp / totalProductosInsp * 100) : 0;
    const pctEnsamblesDelTotal = totalProductosInsp > 0 ? (totalEnsamblesInsp / totalProductosInsp * 100) : 0;
    
    setTextContent('porcentajePiezasDelTotal', pctPiezasDelTotal.toFixed(2) + '%');
    setTextContent('porcentajeEnsamblesDelTotal', pctEnsamblesDelTotal.toFixed(2) + '%');
    
    // Porcentaje de Eficacia e Ineficacia de Piezas respecto al total general
    const pctEficaciaPiezasDelTotal = totalProductosInsp > 0 ? (totalPiezasLiberadas / totalProductosInsp * 100) : 0;
    const pctIneficaciaPiezasDelTotal = totalProductosInsp > 0 ? (totalPiezasPNC / totalProductosInsp * 100) : 0;
    
    setTextContent('porcentajeEficaciaPiezasDelTotal', pctEficaciaPiezasDelTotal.toFixed(2) + '%');
    setTextContent('porcentajeIneficaciaPiezasDelTotal', pctIneficaciaPiezasDelTotal.toFixed(2) + '%');
    
    // Porcentaje de Eficacia e Ineficacia de Ensambles respecto al total general
    const pctEficaciaEnsamblesDelTotal = totalProductosInsp > 0 ? (totalEnsamblesLiberados / totalProductosInsp * 100) : 0;
    const pctIneficaciaEnsamblesDelTotal = totalProductosInsp > 0 ? (totalEnsamblesPNC / totalProductosInsp * 100) : 0;
    
    setTextContent('porcentajeEficaciaEnsamblesDelTotal', pctEficaciaEnsamblesDelTotal.toFixed(2) + '%');
    setTextContent('porcentajeIneficaciaEnsamblesDelTotal', pctIneficaciaEnsamblesDelTotal.toFixed(2) + '%');

    console.log('✅ Estadísticas actualizadas correctamente');
}

// ============================================================================
// FUNCIONES PARA VER FOLIOS
// ============================================================================

/**
 * Ver folios de PNC
 */
function verFoliosPNC() {
    console.log('📋 Cargando folios de PNC...');
    
    const filtroGIC = document.getElementById('filtroGIC')?.value || '';
    const filtroIB = document.getElementById('filtroIB')?.value || '';
    const fechaInicio = document.getElementById('fechaInicio')?.value || '';
    const fechaFin = document.getElementById('fechaFin')?.value || '';
    const filtroInspector = document.getElementById('filtroInspector')?.value || '';
    const filtroProceso = document.getElementById('filtroProceso')?.value || '';
    const checkTodos = document.getElementById('checkTodosProcesos');
    let filtroProcesoOrigen = [];

    if (checkTodos && checkTodos.checked) {
        // Si "Todos" está marcado, no filtrar por proceso origen
        filtroProcesoOrigen = [];
    } else {
        // Si no, obtener los seleccionados
        const checkboxesProcesos = document.querySelectorAll('.checkbox-proceso-origen:checked');
        filtroProcesoOrigen = Array.from(checkboxesProcesos).map(cb => cb.value);
    }
    const formData = new FormData();
    formData.append('accion', 'obtener_folios_pnc');
    formData.append('filtro_gic', filtroGIC);
    formData.append('filtro_ib', filtroIB);
    formData.append('fecha_inicio', fechaInicio);
    formData.append('fecha_fin', fechaFin);
    formData.append('filtro_inspector', filtroInspector);
    formData.append('filtro_proceso', filtroProceso);

    // Agregar cada proceso origen como un elemento separado del array
    filtroProcesoOrigen.forEach((proceso, index) => {
        formData.append(`filtro_proceso_origen[${index}]`, proceso);
    });
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Folios recibidos:', data);
        mostrarModalFolios(data);
    })
    .catch(err => console.error('❌ Error cargando folios:', err));
}

/**
 * Mostrar modal con folios
 */
function mostrarModalFolios(folios) {
    const tbody = document.getElementById('tablaFoliosBody');
    const totalFolios = document.getElementById('totalFoliosRegistrados');
    
    if (!tbody || !totalFolios) return;
    
    totalFolios.textContent = folios.length;
    tbody.innerHTML = '';
    
    if (folios.length === 0) {
        tbody.innerHTML = '<tr><td colspan="11" class="text-center text-muted">No se encontraron folios con los filtros aplicados</td></tr>';
    } else {
        folios.forEach((folio, index) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${index + 1}</td>
                <td><span class="badge bg-primary">${escapeHtml(folio.folio_completo || 'N/A')}</span></td>
                <td>${escapeHtml(folio.folio_area || 'N/A')}</td>
                <td>${escapeHtml(folio.folio_numero || 'N/A')}</td>
                <td><span class="badge bg-warning text-dark">${escapeHtml(folio.folio_accion || 'N/A')}</span></td>
                <td class="text-start" style="max-width: 250px; white-space: normal;">${escapeHtml(folio.folio_descripcion || 'N/A')}</td>
                <td>${formatearFecha(folio.fecha_inspeccion)}</td>
                <td><span class="badge bg-info">${escapeHtml(folio.gic)}-${escapeHtml(folio.ib)}</span></td>
                <td>${escapeHtml(folio.proceso || 'N/A')}</td>
                <td>${escapeHtml(folio.subcategoria || 'N/A')}</td>
                <td>${escapeHtml(folio.inspector_nombre || 'N/A')}</td>
            `;
            tbody.appendChild(tr);
        });
    }
    
    // Abrir modal usando jQuery o método nativo
    const modalElement = document.getElementById('modalFoliosPNC');
    if (modalElement) {
        // Intentar con jQuery si está disponible
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalFoliosPNC').modal('show');
        } 
        // Si Bootstrap 5 está disponible
        else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
        // Fallback: manipular clases manualmente
        else {
            modalElement.classList.add('show');
            modalElement.style.display = 'block';
            modalElement.setAttribute('aria-modal', 'true');
            modalElement.removeAttribute('aria-hidden');
            
            // Agregar backdrop
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'modal-backdrop-pnc';
            document.body.appendChild(backdrop);
            document.body.classList.add('modal-open');
        }
    }
}

// ============================================================================
// FUNCIONES DE BOTONES
// ============================================================================

/**
 * Botón Buscar - Cargar todos los datos con filtros
 */
function buscarPNC() {
    console.log('🔍 Buscando PNC con filtros...');
    cargarResumenGeneral();
}



// ============================================================================
// FUNCIONES AUXILIARES
// ============================================================================

/**
 * Establecer contenido de texto de forma segura
 */
function setTextContent(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value;
    }
}

/**
 * Escapar HTML
 */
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

/**
 * Formatear fecha
 */
function formatearFecha(fecha) {
    if (!fecha) return 'N/A';
    const [year, month, day] = fecha.split('-');
    return `${day}/${month}/${year}`;
}

// ============================================================================
// CARGAR FOLIOS PNC
// ============================================================================

/**
 * Cargar folios de PNC con los filtros aplicados
 */
function cargarFoliosPNC() {
    const filtroGIC = document.getElementById('filtroGIC')?.value || '';
    const filtroIB = document.getElementById('filtroIB')?.value || '';
    const fechaInicio = document.getElementById('fechaInicio')?.value || '';
    const fechaFin = document.getElementById('fechaFin')?.value || '';
    const filtroInspector = document.getElementById('filtroInspector')?.value || '';
    const filtroProceso = document.getElementById('filtroProceso')?.value || '';
    const checkTodos = document.getElementById('checkTodosProcesos');
    let filtroProcesoOrigen = [];

    if (checkTodos && checkTodos.checked) {
        // Si "Todos" está marcado, no filtrar por proceso origen
        filtroProcesoOrigen = [];
    } else {
        // Si no, obtener los seleccionados
        const checkboxesProcesos = document.querySelectorAll('.checkbox-proceso-origen:checked');
        filtroProcesoOrigen = Array.from(checkboxesProcesos).map(cb => cb.value);
    }
    console.log('📋 Cargando folios de PNC...');
    
    const formData = new FormData();
    formData.append('accion', 'obtener_folios_pnc');
    
    formData.append('filtro_gic', filtroGIC);
    formData.append('filtro_ib', filtroIB);
    formData.append('fecha_inicio', fechaInicio);
    formData.append('fecha_fin', fechaFin);
    formData.append('filtro_inspector', filtroInspector);
    formData.append('filtro_proceso', filtroProceso);

    // Agregar cada proceso origen como un elemento separado del array
    filtroProcesoOrigen.forEach((proceso, index) => {
        formData.append(`filtro_proceso_origen[${index}]`, proceso);
    });
    
    fetch('modules/producto_no_conforme/PNCController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log('📊 Folios recibidos:', data);
        mostrarTablaFolios(data);
    })
    .catch(err => console.error('❌ Error cargando folios:', err));
}

/**
 * Mostrar tabla de folios
 */
/**
 * Mostrar tabla de folios
 */
function mostrarTablaFolios(folios) {
    const tbody = document.getElementById('tablaFoliosBody');
    const totalFolios = document.getElementById('totalFoliosCount');
    
    if (!tbody || !totalFolios) return;
    
    totalFolios.textContent = folios.length;
    tbody.innerHTML = '';
    
    if (folios.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="13">
                    <div class="empty-message">
                        <i class="fas fa-inbox"></i>
                        <p>No se encontraron folios con los filtros aplicados</p>
                    </div>
                </td>
            </tr>`;
    } else {
        folios.forEach((folio, index) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="col-num">${index + 1}</td>
                <td class="col-id"><span class="badge-id">#${escapeHtml(folio.inspeccion_id)}</span></td>
                <td class="col-folio"><span class="badge-folio">${escapeHtml(folio.folio_completo || 'N/A')}</span></td>
                <td class="col-area">${escapeHtml(folio.folio_area || 'N/A')}</td>
                <td class="col-numero">${escapeHtml(folio.folio_numero || 'N/A')}</td>
                <td class="col-accion"><span class="badge-accion">${escapeHtml(folio.folio_accion || 'N/A')}</span></td>
                <td class="col-proceso-origen"><span class="badge-proceso">${escapeHtml(folio.folio_proceso_origen || 'N/A')}</span></td>
                <td class="col-descripcion">${escapeHtml(folio.folio_descripcion || 'N/A')}</td>
                <td class="col-fecha-registro">${escapeHtml(folio.folio_fecha_registro || 'N/A')}</td>
                <td class="col-fecha-inspeccion">${formatearFecha(folio.fecha_inspeccion)}</td>
                <td class="col-gic-ib"><span class="badge-gic-ib">${escapeHtml(folio.gic)}-${escapeHtml(folio.ib)}</span></td>
                <td class="col-proceso">${escapeHtml(folio.proceso || 'N/A')}</td>
                <td class="col-inspector">${escapeHtml(folio.inspector_nombre || 'N/A')}</td>
            `;
            tbody.appendChild(tr);
        });
    }
}

/**
 * Cerrar modal manualmente
 */
function cerrarModalPNC() {
    const modalElement = document.getElementById('modalFoliosPNC');
    if (!modalElement) return;
    
    // Intentar con jQuery si está disponible
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalFoliosPNC').modal('hide');
    } 
    // Si Bootstrap 5 está disponible
    else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) {
            modalInstance.hide();
        }
    }
    // Fallback: manipular clases manualmente
    else {
        modalElement.classList.remove('show');
        modalElement.style.display = 'none';
        modalElement.removeAttribute('aria-modal');
        modalElement.setAttribute('aria-hidden', 'true');
        
        // Remover backdrop
        const backdrop = document.getElementById('modal-backdrop-pnc');
        if (backdrop) {
            backdrop.remove();
        }
        document.body.classList.remove('modal-open');
    }
}

// Event listener para cerrar modal al hacer clic en el backdrop
document.addEventListener('click', (e) => {
    if (e.target && e.target.id === 'modal-backdrop-pnc') {
        cerrarModalPNC();
    }
});

// Event listener para cerrar modal con la tecla ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const modalElement = document.getElementById('modalFoliosPNC');
        if (modalElement && modalElement.classList.contains('show')) {
            cerrarModalPNC();
        }
    }
});

/**
 * Botón Limpiar Filtros
 */
function limpiarFiltros() {
    const filtroGIC = document.getElementById('filtroGIC');
    const filtroIB = document.getElementById('filtroIB');
    const fechaInicio = document.getElementById('fechaInicio');
    const fechaFin = document.getElementById('fechaFin');
    const filtroInspector = document.getElementById('filtroInspector');
    const filtroProceso = document.getElementById('filtroProceso');
    
    if (filtroGIC) filtroGIC.value = '';
    if (filtroIB) filtroIB.value = '';
    if (fechaInicio) fechaInicio.value = '';
    if (fechaFin) fechaFin.value = '';
    if (filtroInspector) filtroInspector.value = '';
    if (filtroProceso) filtroProceso.value = '';
    
    
    console.log('🧹 Filtros limpiados');
    buscarPNC();
}