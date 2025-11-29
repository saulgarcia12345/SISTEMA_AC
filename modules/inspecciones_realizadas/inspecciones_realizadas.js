document.addEventListener('DOMContentLoaded', () => {
    cargarFiltros();
    cargarInspecciones();

    const formFiltros = document.getElementById('formFiltros');
    const btnLimpiar = document.getElementById('btnLimpiarFiltros');

    // Aplicar filtros
    formFiltros.addEventListener('submit', (e) => {
        e.preventDefault();
        cargarInspecciones();
    });

    // Limpiar filtros
    btnLimpiar.addEventListener('click', () => {
        formFiltros.reset();
        document.getElementById('inspector_id').value = 'todos';
        document.getElementById('proceso').value = 'todos';
        document.getElementById('tipo_inspeccion').value = 'todos';
        document.getElementById('ensamble').value = 'todos';
        document.getElementById('soldador_id').value = 'todos';
        cargarInspecciones();
    });
});

// Cargar opciones de filtros desde el servidor
function cargarFiltros() {
    const formData = new FormData();
    formData.append('accion', 'obtener_filtros');

    fetch('modules/inspecciones_realizadas/InspeccionesController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        // Llenar select de inspectores
        const selectInspector = document.getElementById('inspector_id');
        data.inspectores.forEach(inspector => {
            const option = document.createElement('option');
            option.value = inspector.id;
            option.textContent = inspector.alias;
            selectInspector.appendChild(option);
        });

        // Llenar select de procesos
        const selectProceso = document.getElementById('proceso');
        data.procesos.forEach(proceso => {
            const option = document.createElement('option');
            option.value = proceso.proceso;
            option.textContent = proceso.proceso;
            selectProceso.appendChild(option);
        });

        // Llenar select de ensambles
        const selectEnsamble = document.getElementById('ensamble');
        data.ensambles.forEach(ensamble => {
            const option = document.createElement('option');
            option.value = ensamble.ensamble;
            option.textContent = ensamble.ensamble;
            selectEnsamble.appendChild(option);
        });

        // Llenar select de soldadores
        const selectSoldador = document.getElementById('soldador_id');
        data.soldadores.forEach(soldador => {
            const option = document.createElement('option');
            option.value = soldador.id;
            option.textContent = soldador.nombre_completo;
            selectSoldador.appendChild(option);
        });
    })
    .catch(err => console.error('Error cargando filtros:', err));
}

// Cargar inspecciones con filtros aplicados
function cargarInspecciones() {
    const formData = new FormData(document.getElementById('formFiltros'));
    formData.append('accion', 'listar');

    fetch('modules/inspecciones_realizadas/InspeccionesController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('tablaInspecciones').innerHTML = html;

        // Agregar eventos a botones de ver detalle
        document.querySelectorAll('.btn-ver').forEach(btn => {
            btn.addEventListener('click', () => {
                verDetalle(btn.dataset.id);
            });
        });

        // Agregar eventos a botones de eliminar
        document.querySelectorAll('.btn-eliminar').forEach(btn => {
            btn.addEventListener('click', () => {
                eliminarInspeccion(btn.dataset.id);
            });
        });
    })
    .catch(err => console.error('Error cargando inspecciones:', err));
}

// Ver detalle de inspección
function verDetalle(id) {
    const formData = new FormData();
    formData.append('accion', 'obtener');
    formData.append('id', id);

    fetch('modules/inspecciones_realizadas/InspeccionesController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        mostrarModalDetalle(data);
    })
    .catch(err => console.error('Error obteniendo detalle:', err));
}


// Mostrar modal con detalle completo - ACTUALIZADO
function mostrarModalDetalle(data) {
    const contenido = document.getElementById('detalleContenido');
    
    // Badge para tipo de horario
    let badgeTipoHorario = '';
    if (data.tipo_horario === 'normal') {
        badgeTipoHorario = '<span class="badge bg-success">Normal</span>';
    } else if (data.tipo_horario === 'extra') {
        badgeTipoHorario = '<span class="badge bg-warning text-dark">Extra</span>';
    } else {
        badgeTipoHorario = '<span class="badge bg-secondary">N/A</span>';
    }
    
    // Badge para soldador autorizado
    let badgeSoldadorAutorizado = '';
    if (data.soldador_autorizado === 'si') {
        badgeSoldadorAutorizado = '<span class="badge bg-success">Sí autorizado</span>';
    } else if (data.soldador_autorizado === 'no') {
        badgeSoldadorAutorizado = '<span class="badge bg-danger">No autorizado</span>';
    } else {
        badgeSoldadorAutorizado = '<span class="badge bg-secondary">N/A</span>';
    }
    
    let html = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">📋 Información General</h6>
                <table class="table table-sm">
                    <tr><th>ID:</th><td>${data.id}</td></tr>
                    <tr><th>Fecha:</th><td>${formatearFecha(data.fecha)}</td></tr>
                    <tr><th>Hora Inicio:</th><td>${data.hora_inicio}</td></tr>
                    <tr><th>Hora Fin:</th><td>${data.hora_fin}</td></tr>
                    <tr><th>Duración:</th><td><strong>${data.duracion_minutos} minutos</strong></td></tr>
                    <tr><th>Tipo Horario:</th><td>${badgeTipoHorario}</td></tr>
                    <tr><th>Inspector:</th><td>${data.inspector_nombre}</td></tr>
                    <tr><th>Proceso:</th><td>${data.proceso}</td></tr>
                    <tr><th>Subproceso 1:</th><td>${data.subproceso_nivel_1}</td></tr>
                    <tr><th>Subproceso 2:</th><td>${data.subproceso_nivel_2}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">🔍 Detalles de Inspección</h6>
                <table class="table table-sm">
                    <tr><th>GIC:</th><td><span class="badge bg-info">${data.gic}</span></td></tr>
                    <tr><th>IB:</th><td><span class="badge bg-secondary">${data.ib}</span></td></tr>
                    <tr><th>Subcategoría:</th><td>${data.subcategoria}</td></tr>
                    <tr><th>Tipo Inspección:</th><td>${data.tipo_inspeccion}</td></tr>
                    <tr><th>Tipo Fabricación:</th><td>${data.tipo_fabricacion > 0 ? 'Tipo ' + data.tipo_fabricacion : 'N/A'}</td></tr>
                    <tr><th>Categoría Fabricación:</th><td>${data.categoria_fabricacion}</td></tr>
                    <tr><th>Ensamble:</th><td>${data.ensamble}</td></tr>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <h6 class="text-primary">👷 Soldadura</h6>
                <table class="table table-sm">
                    <tr><th>Aplica Soldadura:</th><td>${data.aplica_soldadura_select}</td></tr>
                    <tr><th>Soldador:</th><td>${data.soldador_nombre || 'N/A'}</td></tr>
                    <tr><th>Número Soldador:</th><td>${data.numero_soldador}</td></tr>
                    <tr><th>Cumple:</th><td>${data.soldadura_cumple_select}</td></tr>
                    <tr><th>Autorizado:</th><td>${badgeSoldadorAutorizado}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">📊 Cantidades</h6>
                <table class="table table-sm">
                    <tr><th>Cantidad:</th><td class="fw-bold">${data.cantidad}</td></tr>
                    <tr><th>Liberado:</th><td class="text-success fw-bold">${data.cantidad_liberado}</td></tr>
                    <tr><th>PNC:</th><td class="text-danger fw-bold">${data.cantidad_pnc}</td></tr>
                    <tr><th>Retrabajo:</th><td class="text-warning fw-bold">${data.cantidad_retrabajo}</td></tr>
                    <tr><th>Reproceso:</th><td class="text-warning fw-bold">${data.cantidad_reproceso}</td></tr>
                    <tr><th>Concesión (LBC):</th><td class="text-info fw-bold">${data.cantidad_concesion}</td></tr>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <h6 class="text-primary">🧪 Pruebas Especiales</h6>
                <table class="table table-sm">
                    <tr><th>Aplica Muestra:</th><td>${data.aplica_muestra_select}</td></tr>
                    <tr><th>Aplica Prueba:</th><td>${data.aplica_prueba_select}</td></tr>
                    <tr><th>Tipos de Prueba:</th><td>${formatearJSON(data.tipos_prueba)}</td></tr>
                    <tr><th>Validando Plantilla:</th><td>${data.validando_plantilla}</td></tr>
                    <tr><th>Aplica Especial:</th><td>${data.aplica_especial_select}</td></tr>
                    <tr><th>Tipos Especial:</th><td>${formatearJSON(data.tipos_especial)}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">📦 Maquila</h6>
                <table class="table table-sm">
                    <tr><th>Proveedor:</th><td>${data.proveedor}</td></tr>
                    <tr><th>Orden de Compra:</th><td>${data.orden_compra > 0 ? data.orden_compra : 'N/A'}</td></tr>
                </table>
                
                <h6 class="text-primary mt-3">📄 Folios</h6>
                <table class="table table-sm">
                    <tr><th>Aplica Folio:</th><td>${data.aplica_folio_select}</td></tr>
                </table>
                
                <h6 class="text-primary mt-3">🕐 Auditoría</h6>
                <table class="table table-sm">
                    <tr><th>Fecha Registro:</th><td>${data.fecha_registro ? new Date(data.fecha_registro).toLocaleString('es-MX') : 'N/A'}</td></tr>
                    <tr><th>Última Actualización:</th><td>${data.fecha_actualizacion ? new Date(data.fecha_actualizacion).toLocaleString('es-MX') : 'N/A'}</td></tr>
                </table>
            </div>
        </div>
    `;

    // Mostrar discontinuidades si existen
    if (data.discontinuidades && data.discontinuidades !== 'null') {
        const discontinuidades = typeof data.discontinuidades === 'string' 
            ? JSON.parse(data.discontinuidades) 
            : data.discontinuidades;
        
        if (discontinuidades && discontinuidades.length > 0) {
            html += `
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-danger">⚠️ Discontinuidades</h6>
                        <ul class="list-group">
                            ${discontinuidades.map(d => `<li class="list-group-item">${d}</li>`).join('')}
                        </ul>
                    </div>
                </div>
            `;
        }
    }

    // Mostrar folios si existen
    if (data.folios && data.folios.length > 0) {
        html += `
            <div class="row mt-3">
                <div class="col-12">
                    <h6 class="text-primary">📋 Folios Asociados</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Área</th>
                                <th>Número</th>
                                <th>Acción</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.folios.map(folio => `
                                <tr>
                                    <td>${folio.folio_area}</td>
                                    <td>${folio.folio_numero}</td>
                                    <td>${folio.folio_accion}</td>
                                    <td>${folio.folio_descripcion}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    contenido.innerHTML = html;
    
    // Mostrar modal usando Bootstrap 5
    const modal = new bootstrap.Modal(document.getElementById('modalDetalle'));
    modal.show();
}

// Eliminar inspección
function eliminarInspeccion(id) {
    if (!confirm('¿Está seguro de eliminar esta inspección? Esta acción no se puede deshacer.')) {
        return;
    }

    const formData = new FormData();
    formData.append('accion', 'eliminar');
    formData.append('id', id);

    fetch('modules/inspecciones_realizadas/InspeccionesController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.mensaje);
        if (data.exito) {
            cargarInspecciones();
        }
    })
    .catch(err => console.error('Error eliminando inspección:', err));
}

// Funciones auxiliares
function formatearFecha(fecha) {
    const [year, month, day] = fecha.split('-');
    return `${day}/${month}/${year}`;
}

function formatearJSON(json) {
    if (!json || json === 'null' || json === 'N/A') return 'N/A';
    try {
        const data = typeof json === 'string' ? JSON.parse(json) : json;
        if (Array.isArray(data)) {
            return data.join(', ');
        }
        return JSON.stringify(data);
    } catch (e) {
        return json;
    }
}