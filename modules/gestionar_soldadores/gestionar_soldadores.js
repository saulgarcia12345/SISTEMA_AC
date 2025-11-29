document.addEventListener('DOMContentLoaded', () => {

    // Verificar si el usuario puede editar (viene del PHP)
    const puedeEditar = document.getElementById('formSoldador') !== null;

    // Si no puede editar, deshabilitar funcionalidad de edición
    if (!puedeEditar) {
        console.log('Modo solo lectura: Usuario inspector');
    }

    cargarSoldadores();

    const form = document.getElementById('formSoldador');
    const limpiarBtn = document.getElementById('btnLimpiar');

    // Controlar visibilidad de campos de fabricación
    if (form) {
        const tiposFabricacion = document.querySelectorAll('input[name="tipos_fabricacion[]"]');
        tiposFabricacion.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                const tipo = checkbox.value;
                const contenedor = document.getElementById(`contenedor_fabricacion_${tipo}`);
                
                if (checkbox.checked) {
                    contenedor.style.display = 'block';
                } else {
                    contenedor.style.display = 'none';
                    
                    // Limpiar TODOS los checkboxes de subcategorías
                    document.querySelectorAll(`.fabricacion-${tipo}-item`).forEach(cb => {
                        cb.checked = false;
                    });
                    
                    // Limpiar checkbox de "Todos"
                    const checkTodos = document.getElementById(`fabricacion_${tipo}_todos`);
                    if (checkTodos) {
                        checkTodos.checked = false;
                    }
                }
            });
        });

        // Validación del número de soldador (solo 4 dígitos)
        document.getElementById('numero_soldador').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);
        });
    }

    // Event listeners para filtros
    document.getElementById('filtroNombre').addEventListener('input', filtrarTabla);
    document.getElementById('filtroEnsamble').addEventListener('change', filtrarTabla);
    document.getElementById('filtroEmpresa').addEventListener('input', filtrarTabla);
    document.getElementById('filtroEstatus').addEventListener('change', filtrarTabla);

    document.getElementById('btnLimpiarFiltros').addEventListener('click', () => {
        document.getElementById('filtroNombre').value = '';
        document.getElementById('filtroEnsamble').value = '';
        document.getElementById('filtroEmpresa').value = '';
        document.getElementById('filtroEstatus').value = '';
        filtrarTabla();
    });


    // Submit del formulario (solo si existe)
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            // Validaciones
            const tiposSeleccionados = document.querySelectorAll('input[name="tipos_fabricacion[]"]:checked');
            if (tiposSeleccionados.length === 0) {
                alert('Debe seleccionar al menos un tipo de fabricación');
                return;
            }

            const procesosSeleccionados = document.querySelectorAll('input[name="procesos_soldadura[]"]:checked');
            if (procesosSeleccionados.length === 0) {
                alert('Debe seleccionar al menos un proceso de soldadura');
                return;
            }

            // Crear FormData y filtrar manualmente
            const formData = new FormData();
            
            // Agregar campos básicos
            const camposBasicos = ['soldador_id', 'ensamble', 'nombre', 'apellido', 'empresa', 
                                'numero_soldador', 'certificado', 'estatus'];
            camposBasicos.forEach(campo => {
                const elemento = document.getElementById(campo);
                if (elemento && elemento.value) {
                    formData.append(campo, elemento.value);
                }
            });

            // Agregar tipos de fabricación seleccionados
            const tiposArray = Array.from(tiposSeleccionados).map(cb => cb.value);
            tiposArray.forEach(tipo => {
                formData.append('tipos_fabricacion[]', tipo);
            });

            // Agregar SOLO las subcategorías de los tipos seleccionados
            tiposArray.forEach(tipo => {
                const checkboxesSubcategorias = document.querySelectorAll(`.fabricacion-${tipo}-item:checked`);
                checkboxesSubcategorias.forEach(cb => {
                    formData.append(`fabricacion_${tipo}[]`, cb.value);
                });
            });

            // Agregar procesos de soldadura
            procesosSeleccionados.forEach(cb => {
                formData.append('procesos_soldadura[]', cb.value);
            });

            // Determinar acción
            const accion = formData.get('soldador_id') ? 'actualizar' : 'crear';
            formData.append('accion', accion);

            // Enviar petición
            fetch('modules/gestionar_soldadores/SoldadorController.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.mensaje);
                if (data.exito) {
                    limpiarFormulario();
                    cargarSoldadores();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al procesar la solicitud');
            });
        });

        // Manejar checkbox "Todos" para cada tipo de fabricación
        for (let i = 1; i <= 4; i++) {
            const checkTodos = document.getElementById(`fabricacion_${i}_todos`);
            const checkboxesItems = document.querySelectorAll(`.fabricacion-${i}-item`);
            
            if (checkTodos) {
                // Cuando se marca/desmarca "Todos"
                checkTodos.addEventListener('change', function() {
                    checkboxesItems.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });
                
                // Cuando se marca/desmarca algún item individual
                checkboxesItems.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            checkTodos.checked = false;
                        } else {
                            const todosSeleccionados = Array.from(checkboxesItems).every(cb => cb.checked);
                            checkTodos.checked = todosSeleccionados;
                        }
                    });
                });
            }
        }

        if (limpiarBtn) {
            limpiarBtn.addEventListener('click', limpiarFormulario);
        }
    }

    function limpiarFormulario() {
        form.reset();
        document.getElementById('soldador_id').value = '';
        
        for (let i = 1; i <= 4; i++) {
            document.getElementById(`contenedor_fabricacion_${i}`).style.display = 'none';
            document.querySelectorAll(`.fabricacion-${i}-item`).forEach(cb => cb.checked = false);
            const checkTodos = document.getElementById(`fabricacion_${i}_todos`);
            if (checkTodos) checkTodos.checked = false;
        }
    }
});

function filtrarTabla() {
    const filtroNombre = document.getElementById('filtroNombre').value.toLowerCase();
    const filtroEnsamble = document.getElementById('filtroEnsamble').value;
    const filtroEmpresa = document.getElementById('filtroEmpresa').value.toLowerCase();
    const filtroEstatus = document.getElementById('filtroEstatus').value;

    const filas = document.querySelectorAll('#tablaSoldadores tbody tr');
    let contador = 0;

    filas.forEach(fila => {
        // Las columnas siempre están en la misma posición independientemente del rol
        const ensamble = fila.cells[0].textContent;
        const nombre = fila.cells[1].textContent.toLowerCase();
        const empresa = fila.cells[2].textContent.toLowerCase();
        
        // El estatus siempre está en la columna 8 (índice 8)
        const estatusBadge = fila.cells[8].querySelector('.badge');
        const estatus = estatusBadge ? estatusBadge.textContent.trim() : '';

        const cumpleNombre = !filtroNombre || nombre.includes(filtroNombre);
        const cumpleEnsamble = !filtroEnsamble || ensamble === filtroEnsamble;
        const cumpleEmpresa = !filtroEmpresa || empresa.includes(filtroEmpresa);
        const cumpleEstatus = !filtroEstatus || estatus === filtroEstatus;

        if (cumpleNombre && cumpleEnsamble && cumpleEmpresa && cumpleEstatus) {
            fila.style.display = '';
            contador++;
        } else {
            fila.style.display = 'none';
        }
    });

    document.getElementById('contadorSoldadores').textContent = contador;
}

function cargarSoldadores() {
    const formData = new FormData();
    formData.append('accion', 'listar');

    fetch('modules/gestionar_soldadores/SoldadorController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }
        return res.text();
    })
    .then(html => {
        if (!html || html.trim() === '') {
            throw new Error('Respuesta vacía del servidor');
        }
        
        document.getElementById('tablaSoldadores').innerHTML = html;
        filtrarTabla();

        // Verificar si el usuario puede editar
        const puedeEditar = document.getElementById('formSoldador') !== null;
        
        // Solo agregar eventos si el usuario puede editar
        if (puedeEditar) {
            // Evento para editar soldador
            document.querySelectorAll('.btn-editar').forEach(btn => {
                btn.addEventListener('click', () => {
                    const formData = new FormData();
                    formData.append('accion', 'obtener');
                    formData.append('id', btn.dataset.id);

                    fetch('modules/gestionar_soldadores/SoldadorController.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log('=== DATOS RECIBIDOS ===');
                        console.log('Soldador:', data);
                        
                        // Llenar campos básicos
                        document.getElementById('soldador_id').value = data.id;
                        document.getElementById('ensamble').value = data.ensamble;
                        document.getElementById('nombre').value = data.nombre;
                        document.getElementById('apellido').value = data.apellido;
                        document.getElementById('empresa').value = data.empresa;
                        document.getElementById('numero_soldador').value = data.numero_soldador;
                        document.getElementById('certificado').value = data.certificado;
                        document.getElementById('estatus').value = data.estatus;

                        // LIMPIAR TODO primero
                        for (let i = 1; i <= 4; i++) {
                            document.getElementById(`contenedor_fabricacion_${i}`).style.display = 'none';
                            document.querySelectorAll(`.fabricacion-${i}-item`).forEach(cb => cb.checked = false);
                            const checkTodos = document.getElementById(`fabricacion_${i}_todos`);
                            if (checkTodos) checkTodos.checked = false;
                        }

                        // Marcar tipos de fabricación y mostrar contenedores
                        const tiposFabricacion = data.tipos_fabricacion ? 
                            data.tipos_fabricacion.split(',').map(t => t.trim()) : [];
                        console.log('Tipos de fabricación:', tiposFabricacion);
                        
                        document.querySelectorAll('input[name="tipos_fabricacion[]"]').forEach(cb => {
                            cb.checked = tiposFabricacion.includes(cb.value);
                            if (cb.checked) {
                                document.getElementById(`contenedor_fabricacion_${cb.value}`).style.display = 'block';
                            }
                        });

                        // Función para normalizar strings
                        function normalizeString(str) {
                            if (!str) return '';
                            return str
                                .trim()
                                .toLowerCase()
                                .replace(/\s+/g, ' ')
                                .replace(/[\r\n\t]/g, '')
                                .normalize('NFD')
                                .replace(/[\u0300-\u036f]/g, '');
                        }

                        // Procesar subcategorías SOLO para tipos seleccionados
                        for (let i = 1; i <= 4; i++) {
                            if (tiposFabricacion.includes(i.toString())) {
                                const campo = data[`fabricacion_${i}`];
                                console.log(`\n--- Procesando Tipo ${i} ---`);
                                console.log('Valor BD:', campo);
                                
                                if (campo && campo.trim() !== '') {
                                    const valoresBD = campo
                                        .split(',')
                                        .map(v => v.trim())
                                        .filter(v => v !== '');
                                    
                                    console.log('Valores BD originales:', valoresBD);
                                    
                                    const mapaNormalizado = new Map();
                                    valoresBD.forEach(valor => {
                                        const normalizado = normalizeString(valor);
                                        mapaNormalizado.set(normalizado, valor);
                                    });
                                    
                                    console.log('Map normalizado:', Array.from(mapaNormalizado.keys()));
                                    
                                    let contadorMarcados = 0;
                                    const checkboxes = document.querySelectorAll(`.fabricacion-${i}-item`);
                                    console.log(`Total checkboxes: ${checkboxes.length}`);
                                    
                                    checkboxes.forEach(checkbox => {
                                        const checkboxValue = checkbox.value;
                                        const checkboxNormalizado = normalizeString(checkboxValue);
                                        const shouldCheck = mapaNormalizado.has(checkboxNormalizado);
                                        
                                        checkbox.checked = shouldCheck;
                                        
                                        if (shouldCheck) {
                                            contadorMarcados++;
                                            console.log(`✓ Marcado: "${checkboxValue}"`);
                                        }
                                    });
                                    
                                    console.log(`Marcados: ${contadorMarcados}/${checkboxes.length}`);
                                    
                                    // Marcar "Todos" si corresponde
                                    const todosSeleccionados = contadorMarcados === checkboxes.length;
                                    const checkTodos = document.getElementById(`fabricacion_${i}_todos`);
                                    if (checkTodos) {
                                        checkTodos.checked = todosSeleccionados;
                                        console.log(`Checkbox "Todos": ${todosSeleccionados}`);
                                    }
                                } else {
                                    console.log('Campo vacío o null');
                                }
                            }
                        }

                        // Marcar procesos de soldadura
                        const procesosSoldadura = data.procesos_soldadura ? 
                            data.procesos_soldadura.split(',').map(p => p.trim()) : [];
                        console.log('Procesos de soldadura:', procesosSoldadura);
                        
                        document.querySelectorAll('input[name="procesos_soldadura[]"]').forEach(cb => {
                            cb.checked = procesosSoldadura.includes(cb.value);
                        });
                        
                        console.log('=== CARGA COMPLETADA ===');
                        
                        // Scroll al formulario
                        document.getElementById('formSoldador').scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'start' 
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error al cargar los datos del soldador');
                    });
                });
            });

            // Evento para eliminar soldador
            document.querySelectorAll('.btn-eliminar').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (confirm('¿Está seguro de eliminar este soldador?')) {
                        const formData = new FormData();
                        formData.append('accion', 'eliminar');
                        formData.append('id', btn.dataset.id);

                        fetch('modules/gestionar_soldadores/SoldadorController.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            alert(data.mensaje);
                            if (data.exito) cargarSoldadores();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Error al eliminar el soldador');
                        });
                    }
                });
            });
        }
    })
    .catch(error => {
        console.error('Error detallado:', error);
        document.getElementById('tablaSoldadores').innerHTML = 
            `<div class="alert alert-danger">
                <strong>Error al cargar los soldadores</strong><br>
                ${error.message}<br>
                <small>Revisa la consola del navegador para más detalles</small>
            </div>`;
    });
}