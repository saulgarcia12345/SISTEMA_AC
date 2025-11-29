/**
 * ================================================================
 * MÓDULO: REGISTRO DE INSPECCIONES - JAVASCRIPT
 * ================================================================
 * Descripción: Maneja la lógica del formulario de inspecciones
 * Funcionalidades: Validación, procesos dinámicos, folios, soldadura
 * ================================================================
 */

document.addEventListener("DOMContentLoaded", () => {

    // ================================================================
    // SECCIÓN 1: CONFIGURACIÓN Y CONSTANTES
    // ================================================================
    
    /**
     * MAPA DE SUBCATEGORÍAS
     * Define las subcategorías disponibles con su tipo y categoría de fabricación
     */
    const subcategoriasMap = {
        // Estructura y habilitado (Tipo 1)
        "Barandales": { tipo: 1, categoria: "Estructura y habilitado" },
        "Vigas": { tipo: 1, categoria: "Estructura y habilitado" },
        "Guardas": { tipo: 1, categoria: "Estructura y habilitado" },
        "Tapa": { tipo: 1, categoria: "Estructura y habilitado" },
        "Escaleras": { tipo: 1, categoria: "Estructura y habilitado" },
        "Paso de gato": { tipo: 1, categoria: "Estructura y habilitado" },
        "Plataformas": { tipo: 1, categoria: "Estructura y habilitado" },
        "Charolas": { tipo: 1, categoria: "Estructura y habilitado" },
        "Columnas": { tipo: 1, categoria: "Estructura y habilitado" },
        "Clips": { tipo: 1, categoria: "Estructura y habilitado" },
        "Yugos": { tipo: 1, categoria: "Estructura y habilitado" },
        "Ángulos": { tipo: 1, categoria: "Estructura y habilitado" },
        "Tee's": { tipo: 1, categoria: "Estructura y habilitado" },
        "Canales": { tipo: 1, categoria: "Estructura y habilitado" },
        "Puertas abatibles": { tipo: 1, categoria: "Estructura y habilitado" },

        // Transportadores 1 (Tipo 2)
        "Track": { tipo: 2, categoria: "Transportadores 1" },
        "Actuadores": { tipo: 2, categoria: "Transportadores 1" },
        "Paros": { tipo: 2, categoria: "Transportadores 1" },
        "Antibacks": { tipo: 2, categoria: "Transportadores 1" },

        // Transportadores 2 (Tipo 3)
        "Curvas verticales y horizontales": { tipo: 3, categoria: "Transportadores 2" },
        "Volantes": { tipo: 3, categoria: "Transportadores 2" },
        "Tensor": { tipo: 3, categoria: "Transportadores 2" },
        "Tracks con cambio de drop (quick drop)": { tipo: 3, categoria: "Transportadores 2" },
        "Juntas de Expansión": { tipo: 3, categoria: "Transportadores 2" },
        "Cruces": { tipo: 3, categoria: "Transportadores 2" },
        "Cambiavías": { tipo: 3, categoria: "Transportadores 2" },
        "Tapa flat top": { tipo: 3, categoria: "Transportadores 2" },
        "Cadena": { tipo: 3, categoria: "Transportadores 2" },
        "Motrices": { tipo: 3, categoria: "Transportadores 2" },
        "Transferencias": { tipo: 3, categoria: "Transportadores 2" },
        "Transportador de rodillos (tramo recto, curvas, motrices, etc)": { tipo: 3, categoria: "Transportadores 2" },
        "Posicionador": { tipo: 3, categoria: "Transportadores 2" },
        "Gravity roll": { tipo: 3, categoria: "Transportadores 2" },

        // Proyectos especiales (Tipo 4)
        "Carrier pintura": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier cajas": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier chasis": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier cabina": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier de gancho": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier body side": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier de motor": { tipo: 4, categoria: "Proyectos especiales" },
        "Carrier de combo": { tipo: 4, categoria: "Proyectos especiales" },
        "Skid": { tipo: 4, categoria: "Proyectos especiales" },
        "Turn table": { tipo: 4, categoria: "Proyectos especiales" },
        "Silla ergonomica": { tipo: 4, categoria: "Proyectos especiales" },
        "Gancho de motores": { tipo: 4, categoria: "Proyectos especiales" },
        "Skillet": { tipo: 4, categoria: "Proyectos especiales" },
        "Elevador": { tipo: 4, categoria: "Proyectos especiales" },
        "VDL": { tipo: 4, categoria: "Proyectos especiales" },
        "Shuttle": { tipo: 4, categoria: "Proyectos especiales" },
        "Dosificador": { tipo: 4, categoria: "Proyectos especiales" },
        "Transportadores y Racks Gyptech": { tipo: 4, categoria: "Proyectos especiales" },
        "Dollys": { tipo: 4, categoria: "Proyectos especiales" },
        "Racks": { tipo: 4, categoria: "Proyectos especiales" },
        "Manipuladores": { tipo: 4, categoria: "Proyectos especiales" },
        "Piezas y/o Ensambles Maquinados": { tipo: 4, categoria: "Proyectos especiales" },
        "Otros dispositivos o elementos de transpotador": { tipo: 4, categoria: "Proyectos especiales" }
    };

    /**
     * ESTRUCTURA JERÁRQUICA DE PROCESOS
     * Define la estructura de procesos y subprocesos disponibles
     */
    const procesos = {
        "Corte y Doblez": { 
            "Corte": [], 
            "Doblez": [], 
            "Trazo": [], 
            "Rolado": [] 
        },
        "Maquinado": { 
            "Convencional": [], 
            "CNC": [], 
            "Tratamiento": [],
            "Ensamble": [] 
        },
        "Ensamble": { 
            "Sub-ensamble": [], 
            "Ensamble": [],
            "Trazo": [] 
        },
        "Pintura": { 
            "Pintura": [] 
        },
        "Maquila": {
            "Corte y Doblez": { 
                "Corte": [], 
                "Doblez": [], 
                "Trazo": [], 
                "Rolado": [] 
            },
            "Maquinado": { 
                "Maquinado": [], 
                "Tratamiento": [],
                "Ensamble": [],
                "Tratamiento termico": [],
                "Galvanizado": [],
                "Pavonado": [],
                "Piezas de uretanos": [],
                "Vulcanizados": [],
                "Resortes": [] 
            },
            "Ensamble": { 
                "Ensamble": [] 
            },
            "Pintura": { 
                "Pintura": [] 
            }
        }
    };

    
    // ================================================================
    // SECCIÓN 2: VARIABLES GLOBALES Y ELEMENTOS DEL DOM
    // ================================================================
    
    let contadorFolios = 0;
    let soldadoresActivos = [];
    
    // --- 2.1: Elementos principales del formulario ---
    const form = document.getElementById("formInspeccion");
    const proceso = document.getElementById("proceso");
    const contenedorSubprocesos = document.getElementById("contenedorSubprocesos");
    const subcategoriaSelect = document.getElementById("subcategoria");
    const tipoFabricacionInput = document.getElementById("tipo_fabricacion");
    const categoriaFabricacionInput = document.getElementById("categoria_fabricacion");

    // --- 2.2: Elementos de fecha y hora ---
    const fechaInput = document.getElementById("fecha");
    const horaInicio = document.getElementById("hora_inicio");
    const horaFin = document.getElementById("hora_fin");

    // --- 2.3: Elementos para CNC - Muestra ---
    const contenedorMuestra = document.getElementById("contenedorMuestra");
    const aplicaMuestraSelect = document.getElementById("aplica_muestra_select");
    

    // --- 2.4: Elementos para Pintura - Prueba ---
    const contenedorPruebaPintura = document.getElementById("contenedorPruebaPintura");
    const aplicaPruebaSelect = document.getElementById("aplica_prueba_select");
    const contenedorTiposPrueba = document.getElementById("contenedorTiposPrueba");

    // --- 2.5: Elementos para validación de plantilla ---
    const contenedorPlantilla = document.getElementById("contenedorPlantilla");

    // --- 2.6: Elementos para pruebas especiales ---
    const contenedorEspecial = document.getElementById("contenedorEspecial");
    const aplicaEspecialSelect = document.getElementById("aplica_especial_select");
    const contenedorTiposEspecial = document.getElementById("contenedorTiposEspecial");

    // --- 2.7: Elementos de cantidades ---
    const cantidad = document.getElementById("cantidad");
    const cantidadLiberado = document.getElementById("cantidad_liberado");
    const cantidadPNC = document.getElementById("cantidad_pnc");
    const cantidadRetrabajo = document.getElementById("cantidad_retrabajo");
    const cantidadReproceso = document.getElementById("cantidad_reproceso");
    const cantidadConcesion = document.getElementById("cantidad_concesion");

    // --- 2.8: Elementos de folios ---
    const contenedorAplicaFolio = document.getElementById("contenedorAplicaFolio");
    const aplicaFolioSelect = document.getElementById("aplica_folio_select");
    const contenedorFolios = document.getElementById("contenedorFolios");
    const listaFolios = document.getElementById("listaFolios");
    const btnAgregarFolio = document.getElementById("btnAgregarFolio");

    // --- 2.9: Elementos de maquila ---
    const contenedorMaquila = document.getElementById("contenedorMaquila");
    const contenedorOrdenCompra = document.getElementById("contenedorOrdenCompra");
    const proveedor = document.getElementById("proveedor");
    const ordenCompra = document.getElementById("orden_compra");

    // --- 2.10: Elementos de ensamble ---
    const contenedorEnsamble = document.getElementById("contenedorEnsamble");
    const ensamble = document.getElementById("ensamble");

    // --- 2.11: Elementos para soldadura ---
    const contenedorSoldadura = document.getElementById("contenedorSoldadura");
    const contenedorNumeroSoldador = document.getElementById("contenedorNumeroSoldador");
    const contenedorSoldaduraCumple = document.getElementById("contenedorSoldaduraCumple");
    const contenedorDiscontinuidades = document.getElementById("contenedorDiscontinuidades");
    const aplicaSoldaduraSelect = document.getElementById("aplica_soldadura_select");
    const soldaduraCumpleSelect = document.getElementById("soldadura_cumple_select");
    const numeroSoldador = document.getElementById("numero_soldador");

    // --- 2.12: Nuevo elemento para tipo de inspección ---
    const tipoInspeccionSelect = document.getElementById("tipo_inspeccion");

    // --- 2.13: Botones de acción ---
    const btnLimpiar = document.getElementById("btnLimpiar");

    
    // ================================================================
    // SECCIÓN 3: FUNCIONES AUXILIARES
    // ================================================================

    /**
     * Obtiene todos los checkboxes de tipos de prueba de pintura
     */
    const tiposPruebaChecks = () => document.querySelectorAll('input[name="tipos_prueba[]"]');

    /**
     * Obtiene todos los checkboxes de tipos de prueba especial
     */
    const tiposEspecialChecks = () => document.querySelectorAll('input[name="tipos_especial[]"]');

    /**
     * Formatea una fecha al formato YYYY-MM-DD
     */
    function formatoFecha(fecha) {
        const year = fecha.getFullYear();
        const month = String(fecha.getMonth() + 1).padStart(2, '0');
        const day = String(fecha.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    
    // ================================================================
    // SECCIÓN 4: FUNCIONES DE SOLDADORES
    // ================================================================

    /**
     * Carga soldadores activos desde el controlador
     */
    async function cargarSoldadoresActivos() {
        try {
            const formData = new FormData();
            formData.append('accion', 'obtener_soldadores');

            const response = await fetch('modules/registrar_inspecciones/InspeccionController.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.exito) {
                soldadoresActivos = data.datos;
                actualizarSelectSoldadores();
            } else {
                console.error('Error al cargar soldadores:', data.mensaje);
            }
            
        } catch (error) {
            console.error('Error en la petición:', error);
        }

        
    }

    /**
     * Actualiza el select de soldadores basado en el ensamble seleccionado
     */
    function actualizarSelectSoldadores() {
        const ensambleSeleccionado = ensamble.value;
        const select = document.getElementById('numero_soldador');
        
        select.innerHTML = '<option value="">Seleccione soldador</option>';
        
        let soldadoresFiltrados = soldadoresActivos;
        if (ensambleSeleccionado) {
            soldadoresFiltrados = soldadoresActivos.filter(s => s.ensamble === ensambleSeleccionado);
        }
        
        const porEnsamble = {};
        soldadoresFiltrados.forEach(soldador => {
            if (!porEnsamble[soldador.ensamble]) {
                porEnsamble[soldador.ensamble] = [];
            }
            porEnsamble[soldador.ensamble].push(soldador);
        });
        
        Object.keys(porEnsamble).sort().forEach(ensambleKey => {
            const optgroup = document.createElement('optgroup');
            optgroup.label = `Ensamble ${ensambleKey}`;
            
            porEnsamble[ensambleKey].forEach(soldador => {
                const option = document.createElement('option');
                option.value = soldador.numero_soldador;
                option.textContent = `${soldador.numero_soldador} - ${soldador.nombre_completo} (${soldador.empresa})`;
                option.setAttribute('data-ensamble', soldador.ensamble);
                option.setAttribute('data-nombre', soldador.nombre_completo);
                optgroup.appendChild(option);
            });
            
            select.appendChild(optgroup);
        });
        
        if (soldadoresFiltrados.length === 0) {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = ensambleSeleccionado 
                ? `No hay soldadores activos en ${ensambleSeleccionado}` 
                : 'No hay soldadores activos';
            option.disabled = true;
            select.appendChild(option);
        }
    }

    
    // ================================================================
    // SECCIÓN 5: FUNCIONES DE RESETEO
    // ================================================================

    /**
     * Resetea los controles de CNC (muestra)
     */
    function resetCNC() {
        contenedorMuestra.classList.add("d-none");
        aplicaMuestraSelect.value = "";
        aplicaMuestraSelect.removeAttribute("required");
    }

    /**
     * Resetea los controles de Pintura (prueba)
     */
    function resetPintura() {
        contenedorPruebaPintura.classList.add("d-none");
        aplicaPruebaSelect.value = "";
        aplicaPruebaSelect.removeAttribute("required");
        contenedorTiposPrueba.classList.add("d-none");
        tiposPruebaChecks().forEach(ch => ch.checked = false);
    }

    /**
     * Resetea los controles de pruebas especiales
     */
    function resetEspecial() {

        aplicaEspecialSelect.value = "";
        aplicaEspecialSelect.removeAttribute("required");
        contenedorTiposEspecial.classList.add("d-none");
        tiposEspecialChecks().forEach(ch => ch.checked = false);
    }

    /**
     * Resetea los controles de soldadura
     */
    function resetSoldadura() {
        contenedorSoldadura.classList.add("d-none");
        contenedorNumeroSoldador.classList.add("d-none");
        contenedorSoldaduraCumple.classList.add("d-none");
        contenedorDiscontinuidades.classList.add("d-none");
        
        aplicaSoldaduraSelect.value = "";
        aplicaSoldaduraSelect.removeAttribute("required");
        soldaduraCumpleSelect.value = "";
        soldaduraCumpleSelect.removeAttribute("required");
        
        const selectSoldador = document.getElementById('numero_soldador');
        selectSoldador.value = "";
        selectSoldador.removeAttribute("required");
        
        document.querySelectorAll('input[name="discontinuidades[]"]').forEach(ch => ch.checked = false);
    }

    
    // ================================================================
    // SECCIÓN 6: FUNCIONES DE SUBPROCESOS DINÁMICOS
    // ================================================================

    /**
     * Crea un select dinámico para subprocesos
     * @param {Object} opciones - Objeto con las opciones del select
     * @param {number} nivel - Nivel de profundidad del subproceso
     */
    function crearSelect(opciones, nivel = 1) {
        const contenedor = document.createElement("div");
        contenedor.className = "d-flex flex-column";
        
        const label = document.createElement("label");
        label.className = "form-label fw-bold";
        label.textContent = nivel === 1 ? "Selecciona el subproceso" : `Subproceso ${nivel}`;
        label.htmlFor = "subproceso_nivel_" + nivel;
        
        const select = document.createElement("select");
        select.classList.add("form-select", "mb-2");
        select.name = "subproceso_nivel_" + nivel;
        select.id = "subproceso_nivel_" + nivel;
        select.setAttribute("required", "required");

        select.innerHTML = '<option value="">Seleccione opción</option>';
        Object.keys(opciones).forEach(k => {
            const opt = document.createElement("option");
            opt.value = k;
            opt.textContent = k;
            select.appendChild(opt);
        });

        select.addEventListener("change", () => {
            // Eliminar subprocesos posteriores
            while (contenedor.nextSibling) {
                contenedor.parentNode.removeChild(contenedor.nextSibling);
            }

            const seleccion = select.value;

            // Resetear controles especiales
            resetCNC();
            resetPintura();
            resetSoldadura();

            // Crear siguiente nivel si existe
            if (seleccion && typeof opciones[seleccion] === "object" && Object.keys(opciones[seleccion]).length > 0) {
                contenedor.parentNode.appendChild(crearSelect(opciones[seleccion], nivel + 1));
            }

            // Mostrar control de muestra para CNC
            if (seleccion === "CNC" && Object.keys(opciones[seleccion]).length === 0) {
                contenedorMuestra.classList.remove("d-none");
                aplicaMuestraSelect.setAttribute("required", "required");
            }

            // Mostrar control de prueba para Pintura
            if (seleccion === "Pintura" && Object.keys(opciones[seleccion]).length === 0) {
                contenedorPruebaPintura.classList.remove("d-none");
                aplicaPruebaSelect.setAttribute("required", "required");
            }

            // Mostrar validación de plantilla para Sub-ensamble
            if (proceso.value === "Ensamble" && seleccion === "Sub-ensamble") {
                contenedorPlantilla.classList.remove("d-none");
                document.querySelectorAll('input[name="validando_plantilla"]').forEach(r => r.setAttribute("required", "required"));
            } else {
                contenedorPlantilla.classList.add("d-none");
                document.querySelectorAll('input[name="validando_plantilla"]').forEach(r => {
                    r.checked = false;
                    r.removeAttribute("required");
                });
            }

            // Mostrar soldadura para Ensamble
            if (proceso.value === "Ensamble" && seleccion === "Ensamble") {
                contenedorSoldadura.classList.remove("d-none");
                aplicaSoldaduraSelect.setAttribute("required", "required");
            } else {
                resetSoldadura();
            }
        });

        contenedor.appendChild(label);
        contenedor.appendChild(select);
        
        return contenedor;
    }

    
    // ================================================================
    // SECCIÓN 7: FUNCIONES DE VALIDACIÓN Y ACTUALIZACIÓN
    // ================================================================

    /**
     * Actualiza la visibilidad del botón de pruebas especiales
     */
    function actualizarBotonEspecial() {
        let ocultar = false;

        // Ocultar si el proceso principal es Pintura
        if (proceso.value === "Pintura") {
            ocultar = true;
        }

        // Ocultar si algún subproceso es Pintura
        const selectsSub = contenedorSubprocesos.querySelectorAll("select");
        selectsSub.forEach(sel => {
            if (sel.value === "Pintura") {
                ocultar = true;
            }
        });

        if (ocultar) {
            contenedorEspecial.classList.add("d-none");
            resetEspecial();
        } else if (proceso.value) {
            contenedorEspecial.classList.remove("d-none");
            aplicaEspecialSelect.setAttribute("required", "required");
        }
    }

    /**
     * Actualiza y valida las cantidades de inspección
     */
    function actualizarCantidades() {
        const total = parseInt(cantidad.value) || 0;
        let liberado = parseInt(cantidadLiberado.value) || 0;
        let pnc = parseInt(cantidadPNC.value) || 0;
        let retrabajo = parseInt(cantidadRetrabajo.value) || 0;
        let reproceso = parseInt(cantidadReproceso.value) || 0;
        let concesion = parseInt(cantidadConcesion.value) || 0;

        // Validar que ninguna cantidad exceda el total
        if (liberado > total) {
            alert("⚠️ No se pueden liberar más piezas que las inspeccionadas.");
            liberado = total;
            cantidadLiberado.value = liberado;
        }

        if (pnc > total) {
            alert("⚠️ La cantidad en PNC no puede superar las piezas inspeccionadas.");
            pnc = total;
            cantidadPNC.value = pnc;
        }

        if (retrabajo > total) {
            alert("⚠️ La cantidad de retrabajo no puede superar las piezas inspeccionadas.");
            retrabajo = total;
            cantidadRetrabajo.value = retrabajo;
        }

        if (reproceso > total) {
            alert("⚠️ La cantidad de reproceso no puede superar las piezas inspeccionadas.");
            reproceso = total;
            cantidadReproceso.value = reproceso;
        }

        if (concesion > total) {
            alert("⚠️ La cantidad LBC no puede superar las piezas inspeccionadas.");
            concesion = total;
            cantidadConcesion.value = concesion;
        }

        // Evitar valores negativos
        if (parseInt(cantidadLiberado.value) < 0) cantidadLiberado.value = 0;
        if (parseInt(cantidadPNC.value) < 0) cantidadPNC.value = 0;
        if (parseInt(cantidadRetrabajo.value) < 0) cantidadRetrabajo.value = 0;
        if (parseInt(cantidadReproceso.value) < 0) cantidadReproceso.value = 0;
        if (parseInt(cantidadConcesion.value) < 0) cantidadConcesion.value = 0;

        actualizarVisibilidadFolios();
    }

    /**
     * Actualiza la visibilidad de los controles de folios
     */
    function actualizarVisibilidadFolios() {
        const pnc = parseInt(cantidadPNC.value) || 0;
        const retrabajo = parseInt(cantidadRetrabajo.value) || 0;
        const reproceso = parseInt(cantidadReproceso.value) || 0;
        const concesion = parseInt(cantidadConcesion.value) || 0;

        const hayProblemas = pnc > 0 || retrabajo > 0 || reproceso > 0 || concesion > 0;

        if (hayProblemas) {
            contenedorAplicaFolio.classList.remove("d-none");
            aplicaFolioSelect.setAttribute("required", "required");
            
            // En Maquila, el folio es obligatorio
            if (proceso.value === "Maquila") {
                const opcionNo = aplicaFolioSelect.querySelector('option[value="no"]');
                if (opcionNo) opcionNo.disabled = true;
            } else {
                const opcionNo = aplicaFolioSelect.querySelector('option[value="no"]');
                if (opcionNo) opcionNo.disabled = false;
            }
        } else {
            contenedorAplicaFolio.classList.add("d-none");
            aplicaFolioSelect.value = "";
            aplicaFolioSelect.removeAttribute("required");
            limpiarFolios();
        }
    }

    
    // ================================================================
    // SECCIÓN 8: FUNCIONES DE GESTIÓN DE FOLIOS
    // ================================================================

    /**
     * Crea un nuevo campo de folio con Área de descripción
     */
    function crearCampoFolio() {
        contadorFolios++;
        const folioId = `folio_${contadorFolios}`;
        
        const div = document.createElement("div");
        div.className = "row mb-4 align-items-start border rounded p-3 bg-light";
        div.setAttribute("data-folio-id", contadorFolios);
        
        div.innerHTML = `
            <!-- Encabezado del folio -->
            <div class="col-12 mb-3 d-flex justify-content-between align-items-center">
                <label class="form-label fw-bold mb-0">📋 Folio #${contadorFolios}</label>
                <button type="button" class="btn btn-outline-danger btn-sm btnEliminarFolio" 
                        data-folio-target="${contadorFolios}">
                    🗑️ Eliminar
                </button>
            </div>

            <!-- Primera fila: Área, Número, Proceso Origen -->
            <div class="col-md-3">
                <label class="form-label fw-bold small">Área*</label>
                <select name="folio_area[]" class="form-select form-select-sm" required>
                    <option value="">Selecciona</option>
                    <option value="AC">AC</option>
                    <option value="LOG">LOG</option>
                    <option value="ENS-1">ENS-1</option>
                    <option value="ENS-2">ENS-2</option>
                    <option value="ENS-3">ENS-3</option>
                    <option value="ENS-4">ENS-4</option>
                    <option value="CYD">CYD</option>
                    <option value="MA">MA</option>
                    <option value="MAQ">MAQ</option>
                    <option value="PINT">PINT</option>
                    <option value="EB">EB</option>
                    <option value="IE">IE</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Número de folio*</label>
                <input type="text" name="folio_numero[]" class="form-control form-control-sm" 
                    placeholder="0000" maxlength="4" pattern="\\d{1,4}" required
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,4)">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold small">Proceso que genera*</label>
                <select name="folio_proceso_origen[]" class="form-select form-select-sm" required>
                    <option value="">Selecciona proceso</option>
                    <option value="Produccion">Producción</option>
                    <option value="Diseno y Desarrollo">Diseño y Desarrollo</option>
                    <option value="Enbarques">Embarques</option>
                    <option value="Proveedores">Proveedores</option>
                    <option value="Clientes">Clientes</option>
                </select>
            </div>

            <!-- Segunda fila: Acciones -->
            <div class="col-12 mt-3">
                <label class="form-label fw-bold small">Acciones (selecciona una o más)*</label>
                <div class="row">
                    <div class="col-6">
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="En cuarentena" 
                                id="accion_cuarentena_${contadorFolios}">
                            <label class="form-check-label" for="accion_cuarentena_${contadorFolios}">
                                En cuarentena
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="Retrabajo" 
                                id="accion_retrabajo_${contadorFolios}">
                            <label class="form-check-label" for="accion_retrabajo_${contadorFolios}">
                                Retrabajo
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="Reproceso" 
                                id="accion_reproceso_${contadorFolios}">
                            <label class="form-check-label" for="accion_reproceso_${contadorFolios}">
                                Reproceso
                            </label>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="LBC" 
                                id="accion_lbc_${contadorFolios}">
                            <label class="form-check-label" for="accion_lbc_${contadorFolios}">
                                LBC
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="Reemplazo" 
                                id="accion_reemplazo_${contadorFolios}">
                            <label class="form-check-label" for="accion_reemplazo_${contadorFolios}">
                                Reemplazo/Revisión INC
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input accion-check" type="checkbox" 
                                name="folio_acciones_${contadorFolios}[]" value="Desecho" 
                                id="accion_desecho_${contadorFolios}">
                            <label class="form-check-label" for="accion_desecho_${contadorFolios}">
                                Desecho/Reutilizar
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tercera fila: Descripción -->
            <div class="col-12 mt-3">
                <label class="form-label fw-bold small">Descripción del problema*</label>
                <textarea name="folio_descripcion[]" class="form-control form-control-sm" 
                        rows="2" placeholder="Describe el problema o hallazgo encontrado..." required></textarea>
            </div>

            <!-- Vista previa -->
            <div class="col-12 mt-2 pt-2 border-top">
                <small class="text-muted">
                    <strong>Vista previa:</strong> 
                    <span class="fw-bold text-primary" id="preview_${contadorFolios}">Área - Número - Acciones</span>
                </small>
            </div>
        `;
        
        setTimeout(() => {
            const area = div.querySelector('select[name="folio_area[]"]');
            const numero = div.querySelector('input[name="folio_numero[]"]');
            const procesoSelect = div.querySelector('select[name="folio_proceso_origen[]"]');
            const accionChecks = div.querySelectorAll('.accion-check');
            const preview = div.querySelector(`#preview_${contadorFolios}`);
            
            function actualizarPreview() {
                const areaVal = area.value || 'Área';
                const numeroVal = numero.value || 'Número';
                const accionesSeleccionadas = Array.from(accionChecks)
                    .filter(ch => ch.checked)
                    .map(ch => ch.value);
                const accionVal = accionesSeleccionadas.length > 0 
                    ? accionesSeleccionadas.join(', ') 
                    : 'Acciones';
                preview.textContent = `${areaVal} - ${numeroVal} - ${accionVal}`;
            }

            area.addEventListener('change', actualizarPreview);
            numero.addEventListener('input', actualizarPreview);
            procesoSelect.addEventListener('change', actualizarPreview);
            accionChecks.forEach(check => {
                check.addEventListener('change', actualizarPreview);
            });
        }, 0);
        
        return div;
    }
    /**
     * Limpia todos los folios del formulario
     */
    function limpiarFolios() {
        contenedorFolios.classList.add("d-none");
        listaFolios.innerHTML = "";
        contadorFolios = 0;
    }

    /**
     * Renumera los folios después de eliminar uno
     */
    function renumerarFolios() {
        const foliosExistentes = listaFolios.querySelectorAll('[data-folio-id]');
        
        foliosExistentes.forEach((folio, index) => {
            const numeroFolio = index + 1;
            folio.setAttribute('data-folio-id', numeroFolio);
            
            const label = folio.querySelector('.form-label');
            if (label) {
                label.textContent = `📋 Folio #${numeroFolio}`;
            }
            
            const preview = folio.querySelector('[id^="preview_"]');
            if (preview) {
                preview.id = `preview_${numeroFolio}`;
            }
            
            const btnEliminar = folio.querySelector('.btnEliminarFolio');
            if (btnEliminar) {
                btnEliminar.setAttribute('data-folio-target', numeroFolio);
            }
            
            const area = folio.querySelector('select[name="folio_area[]"]');
            const numero = folio.querySelector('input[name="folio_numero[]"]');
            //const accion = folio.querySelector('select[name="folio_accion[]"]');
            const previewElement = folio.querySelector(`#preview_${numeroFolio}`);
            
            if (area && numero && accion && previewElement) {
                const valorArea = area.value;
                const valorNumero = numero.value;
                //const valorAccion = accion.value;
                
                const newArea = area.cloneNode(true);
                const newNumero = numero.cloneNode(true);
                //const newAccion = accion.cloneNode(true);
                
                newArea.value = valorArea;
                newNumero.value = valorNumero;
                //newAccion.value = valorAccion;
                
                area.parentNode.replaceChild(newArea, area);
                numero.parentNode.replaceChild(newNumero, numero);
                //accion.parentNode.replaceChild(newAccion, accion);


                const accionChecks = folio.querySelectorAll('.accion-check');
                const valoresAcciones = Array.from(accionChecks).map(ch => ch.checked);

                accionChecks.forEach((check, idx) => {
                    check.checked = valoresAcciones[idx];
                    check.addEventListener('change', actualizarPreview);
                });

                
                function actualizarPreview() {
                    const areaVal = newArea.value || 'Área';
                    const numeroVal = newNumero.value || 'Número';
                    const accionVal = newAccion.value || 'Acción';
                    previewElement.textContent = `${areaVal} ${numeroVal} ${accionVal}`;
                }
                
                newArea.addEventListener('change', actualizarPreview);
                newNumero.addEventListener('input', actualizarPreview);
                newAccion.addEventListener('change', actualizarPreview);
                
                actualizarPreview();
            }
        });
        
        contadorFolios = foliosExistentes.length;
    }

    /**
     * Elimina un folio específico
     */
    function eliminarFolio(folioId) {
        const elemento = document.querySelector(`[data-folio-id="${folioId}"]`);
        if (elemento) {
            elemento.remove();
            renumerarFolios();
        }
        
        if (listaFolios.children.length === 0) {
            contenedorFolios.classList.add("d-none");
        }
    }

    
    // ================================================================
    // SECCIÓN 9: INICIALIZACIÓN
    // ================================================================

    // Cargar subcategorías en el select
    Object.keys(subcategoriasMap).forEach(sub => {
        const opt = document.createElement("option");
        opt.value = sub;
        opt.textContent = sub;
        subcategoriaSelect.appendChild(opt);
    });

    // Configurar límites de fecha (hoy y 2 días atrás)
    const hoy = new Date();
    const hace2dias = new Date();
    hace2dias.setDate(hoy.getDate() - 2);

    fechaInput.max = formatoFecha(hoy);
    fechaInput.min = formatoFecha(hace2dias);
    fechaInput.value = formatoFecha(hoy);

    // Cargar soldadores activos
    cargarSoldadoresActivos();

    
    // ================================================================
    // SECCIÓN 10: EVENT LISTENERS - CAMPOS PRINCIPALES
    // ================================================================

    /**
     * Listener para cambio de subcategoría
     * Actualiza el tipo y categoría de fabricación
     */
    subcategoriaSelect.addEventListener("change", () => {
        const sub = subcategoriaSelect.value;
        if (sub && subcategoriasMap[sub]) {
            tipoFabricacionInput.value = subcategoriasMap[sub].tipo;
            categoriaFabricacionInput.value = subcategoriasMap[sub].categoria;
        } else {
            tipoFabricacionInput.value = "";
            categoriaFabricacionInput.value = "";
        }
    });

    /**
     * Listener para cambio de proceso principal
     * Gestiona subprocesos, ensamble y maquila
     */
    proceso.addEventListener("change", () => {
        contenedorSubprocesos.innerHTML = "";

        resetCNC();
        resetPintura();
        resetSoldadura();

        // Crear subprocesos si existen
        if (procesos[proceso.value]) {
            contenedorSubprocesos.classList.remove("d-none");
            contenedorSubprocesos.appendChild(crearSelect(procesos[proceso.value]));
        } else {
            contenedorSubprocesos.classList.add("d-none");
        }

        // Mostrar selector de ensamble si el proceso es Ensamble
        if (proceso.value === "Ensamble") {
            contenedorEnsamble.classList.remove("d-none");
            ensamble.setAttribute("required", "required");
        } else {
            contenedorEnsamble.classList.add("d-none");
            ensamble.value = "";
            ensamble.removeAttribute("required");
        }

        // Mostrar campos de maquila si el proceso es Maquila
        if (proceso.value === "Maquila") {
            contenedorMaquila.classList.remove("d-none");
            contenedorOrdenCompra.classList.remove("d-none");
            proveedor.setAttribute("required", "required");
            ordenCompra.setAttribute("required", "required");
        } else {
            contenedorMaquila.classList.add("d-none");
            contenedorOrdenCompra.classList.add("d-none");
            proveedor.value = "";
            ordenCompra.value = "";
            proveedor.removeAttribute("required");
            ordenCompra.removeAttribute("required");
        }

        actualizarVisibilidadFolios();
        actualizarBotonEspecial();
    });

    /**
     * Listener para cambio de ensamble
     * Actualiza la lista de soldadores disponibles
     */
    ensamble.addEventListener("change", () => {
        const soldadorSeleccionado = document.getElementById('numero_soldador');
        const valorAnterior = soldadorSeleccionado.value;
        
        actualizarSelectSoldadores();
        
        if (valorAnterior) {
            const opcionDisponible = Array.from(soldadorSeleccionado.options).find(
                option => option.value === valorAnterior
            );
            
            if (opcionDisponible) {
                soldadorSeleccionado.value = valorAnterior;
            } else {
                soldadorSeleccionado.value = '';
            }
        }
    });

    /**
     * Listener para cambios en subprocesos
     */
    contenedorSubprocesos.addEventListener("change", () => {
        actualizarBotonEspecial();
    });

    
    // ================================================================
    // SECCIÓN 11: EVENT LISTENERS - HORARIOS
    // ================================================================

    /**
     * Listener para hora de inicio
     * Establece la hora mínima de término
     */
    horaInicio.addEventListener("change", () => {
        horaFin.min = horaInicio.value;
    });

    /**
     * Listener para hora de término
     * Valida que no sea menor a la de inicio
     */
    horaFin.addEventListener("change", () => {
        if (horaFin.value < horaInicio.value) {
            alert("⚠️ La hora de término no puede ser menor que la hora de inicio.");
            horaFin.value = horaInicio.value;
        }
    });

    
    // ================================================================
    // SECCIÓN 12: EVENT LISTENERS - CONTROLES ESPECIALES
    // ================================================================

    /**
     * Listener para aplicación de muestra (CNC)
     */


    /**
     * Listener para aplicación de prueba (Pintura)
     */

    aplicaPruebaSelect.addEventListener("change", () => {
        const valor = aplicaPruebaSelect.value;
        if (valor === "si") {
            contenedorTiposPrueba.classList.remove("d-none");
        } else {
            contenedorTiposPrueba.classList.add("d-none");
            tiposPruebaChecks().forEach(ch => ch.checked = false);
        }
    });

    /**
     * Listener para aplicación de prueba especial
     */
    aplicaEspecialSelect.addEventListener("change", () => {
        const valor = aplicaEspecialSelect.value;
        if (valor === "si") {
            contenedorTiposEspecial.classList.remove("d-none");
        } else {
            contenedorTiposEspecial.classList.add("d-none");
            tiposEspecialChecks().forEach(ch => ch.checked = false);
        }
    });

    
    // ================================================================
    // SECCIÓN 13: EVENT LISTENERS - CANTIDADES
    // ================================================================

    cantidad.addEventListener("input", actualizarCantidades);
    cantidadLiberado.addEventListener("input", actualizarCantidades);
    cantidadPNC.addEventListener("input", actualizarCantidades);
    cantidadRetrabajo.addEventListener("input", actualizarCantidades);
    cantidadReproceso.addEventListener("input", actualizarCantidades);
    cantidadConcesion.addEventListener("input", actualizarCantidades);

    
    // ================================================================
    // SECCIÓN 14: EVENT LISTENERS - FOLIOS
    // ================================================================

    /**
     * Listener para aplicación de folios
     */
    aplicaFolioSelect.addEventListener("change", () => {
        const valor = aplicaFolioSelect.value;
        
        if (valor === "si") {
            contenedorFolios.classList.remove("d-none");
            
            if (listaFolios.children.length === 0) {
                const primerFolio = crearCampoFolio();
                listaFolios.appendChild(primerFolio);
                primerFolio.querySelector('input').focus();
            }
        } else if (valor === "no") {
            limpiarFolios();
        }
    });

    /**
     * Listener para agregar nuevo folio
     */
    btnAgregarFolio.addEventListener("click", () => {
        const nuevoFolio = crearCampoFolio();
        listaFolios.appendChild(nuevoFolio);
        nuevoFolio.querySelector('input').focus();
    });

    /**
     * Listener delegado para eliminar folios
     */
    listaFolios.addEventListener("click", (e) => {
        if (e.target.classList.contains("btnEliminarFolio")) {
            const folioId = parseInt(e.target.getAttribute("data-folio-target"));
            eliminarFolio(folioId);
        }
    });

    
    // ================================================================
    // SECCIÓN 15: EVENT LISTENERS - SOLDADURA
    // ================================================================

    /**
     * Listener para aplicación de soldadura
     */
    aplicaSoldaduraSelect.addEventListener("change", () => {
        const valor = aplicaSoldaduraSelect.value;
        
        if (valor === "si") {
            
            
            contenedorNumeroSoldador.classList.remove("d-none");
            contenedorSoldaduraCumple.classList.remove("d-none");
            numeroSoldador.setAttribute("required", "required");
            soldaduraCumpleSelect.setAttribute("required", "required");
        } else {
            
            
            contenedorNumeroSoldador.classList.add("d-none");
            contenedorSoldaduraCumple.classList.add("d-none");
            contenedorDiscontinuidades.classList.add("d-none");
            numeroSoldador.value = "";
            numeroSoldador.removeAttribute("required");
            soldaduraCumpleSelect.value = "";
            soldaduraCumpleSelect.removeAttribute("required");
            document.querySelectorAll('input[name="discontinuidades[]"]').forEach(ch => ch.checked = false);
        }
    });

    /**
     * Listener para cumplimiento de soldadura
     */
    soldaduraCumpleSelect.addEventListener("change", () => {
        const valor = soldaduraCumpleSelect.value;
        if (valor === "no") {
            contenedorDiscontinuidades.classList.remove("d-none");
        } else {
            contenedorDiscontinuidades.classList.add("d-none");
            document.querySelectorAll('input[name="discontinuidades[]"]').forEach(ch => ch.checked = false);
        }
    });

    
    // ================================================================
    // SECCIÓN 16: BOTÓN LIMPIAR
    // ================================================================

    /**
     * Listener para botón de limpiar formulario
     */
    btnLimpiar.addEventListener("click", () => {
        if (confirm("¿Estás seguro de limpiar el formulario? Se perderán todos los datos ingresados.")) {
            form.reset();
            
            // Resetear campos ocultos

            tipoFabricacionInput.value = "";
            categoriaFabricacionInput.value = "";
            
            // Ocultar todos los contenedores dinámicos
            contenedorSubprocesos.classList.add("d-none");
            contenedorSubprocesos.innerHTML = "";
            contenedorMuestra.classList.add("d-none");
            contenedorPruebaPintura.classList.add("d-none");
            contenedorTiposPrueba.classList.add("d-none");
            contenedorEspecial.classList.add("d-none");
            contenedorTiposEspecial.classList.add("d-none");
            contenedorPlantilla.classList.add("d-none");
            contenedorSoldadura.classList.add("d-none");
            contenedorNumeroSoldador.classList.add("d-none");
            contenedorSoldaduraCumple.classList.add("d-none");
            contenedorDiscontinuidades.classList.add("d-none");
            contenedorMaquila.classList.add("d-none");
            contenedorOrdenCompra.classList.add("d-none");
            contenedorEnsamble.classList.add("d-none");
            contenedorAplicaFolio.classList.add("d-none");
            aplicaFolioSelect.value = "";
            
            limpiarFolios();
            
            // Desmarcar todos los checkboxes
            tiposPruebaChecks().forEach(ch => ch.checked = false);
            tiposEspecialChecks().forEach(ch => ch.checked = false);
            document.querySelectorAll('input[name="discontinuidades[]"]').forEach(ch => ch.checked = false);
            document.querySelectorAll('input[name="validando_plantilla"]').forEach(r => r.checked = false);
            
            // Restaurar fecha actual
            fechaInput.value = formatoFecha(new Date());
            
            // Remover atributos required de campos opcionales
            proveedor.removeAttribute("required");
            ordenCompra.removeAttribute("required");
            ensamble.removeAttribute("required");
            numeroSoldador.removeAttribute("required");
            soldaduraCumpleSelect.removeAttribute("required");
            
            alert("✅ Formulario limpiado correctamente");
        }
    });

    
    // ================================================================
    // SECCIÓN 17: ENVÍO DEL FORMULARIO
    // ================================================================

    /**
     * Listener para envío del formulario
     * Valida y envía los datos al servidor
     */
    // REEMPLAZA LA SECCIÓN 17 COMPLETA (el listener del form.submit) con este código:

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        
        let errores = [];
        
        // Validar pruebas de pintura
        if (!contenedorTiposPrueba.classList.contains("d-none")) {
            const pruebasSeleccionadas = Array.from(tiposPruebaChecks()).filter(ch => ch.checked);
            if (pruebasSeleccionadas.length === 0) {
                errores.push("Debes seleccionar al menos un tipo de prueba de pintura");
            }
        }
        
        // Validar pruebas especiales
        if (!contenedorTiposEspecial.classList.contains("d-none")) {
            const especialesSeleccionadas = Array.from(tiposEspecialChecks()).filter(ch => ch.checked);
            if (especialesSeleccionadas.length === 0) {
                errores.push("Debes seleccionar al menos un tipo de prueba especial");
            }
        }
        
        // Validar discontinuidades
        if (!contenedorDiscontinuidades.classList.contains("d-none")) {
            const discontinuidadesSeleccionadas = Array.from(document.querySelectorAll('input[name="discontinuidades[]"]')).filter(ch => ch.checked);
            if (discontinuidadesSeleccionadas.length === 0) {
                errores.push("Debes seleccionar al menos una discontinuidad");
            }
        }
        
        // Mostrar errores si existen
        if (errores.length > 0) {
            alert("⚠️ Errores en el formulario:\n\n" + errores.join("\n"));
            return false;
        }
        
        // Deshabilitar botón de guardar
        const btnGuardar = form.querySelector('button[type="submit"]');
        const textoOriginal = btnGuardar.innerHTML;
        btnGuardar.disabled = true;
        btnGuardar.innerHTML = '⏳ Guardando...';
        
        try {
            const formData = new FormData(form);
            formData.append('accion', 'crear');
            
            // ============================================================
            // SECCIÓN CRÍTICA: MANEJO DE CAMPOS SELECT
            // ============================================================
            
            const selectFields = [
                'aplica_muestra_select',
                'aplica_prueba_select',
                'aplica_especial_select',
                'aplica_soldadura_select',
            ];

            selectFields.forEach(field => {
                const value = formData.get(field);
                if (!value || value === '' || value.trim() === '') {
                    formData.set(field, 'N/A');
                }
            });

            // Manejar campos que dependen de los _select
            if (formData.get('aplica_prueba_select') !== 'si') {
                formData.delete('tipos_prueba[]');
            }

            if (formData.get('aplica_especial_select') !== 'si') {
                formData.delete('tipos_especial[]');
            }

            if (formData.get('aplica_soldadura_select') !== 'si') {
                formData.delete('numero_soldador');
                formData.delete('soldadura_cumple_select');
                formData.delete('discontinuidades[]');
            }

            // Campos adicionales
            if (!formData.get('soldadura_cumple_select') || formData.get('soldadura_cumple_select') === '') {
                formData.set('soldadura_cumple_select', 'N/A');
            }

            if (!formData.get('aplica_folio_select') || formData.get('aplica_folio_select') === '') {
                formData.set('aplica_folio_select', 'N/A');
            }

            if (!formData.get('validando_plantilla') || formData.get('validando_plantilla') === '') {
                formData.set('validando_plantilla', 'N/A');
            }

            // ============================================================
            // CRÍTICO: MANEJO DE TIPO Y CATEGORÍA DE FABRICACIÓN
            // ============================================================
            const tipoFab = formData.get('tipo_fabricacion');
            const categoriaFab = formData.get('categoria_fabricacion');
            
            console.log('DEBUG - Tipo Fabricación recibido:', tipoFab);
            console.log('DEBUG - Categoría Fabricación recibida:', categoriaFab);
            
            // Si tipo_fabricacion está vacío o es 0, establecer como 0
            if (!tipoFab || tipoFab === '' || tipoFab === '0') {
                formData.set('tipo_fabricacion', '0');
            } else {
                // Asegurarse de que sea un número válido
                const tipoNum = parseInt(tipoFab);
                if (isNaN(tipoNum) || tipoNum < 1 || tipoNum > 4) {
                    formData.set('tipo_fabricacion', '0');
                } else {
                    formData.set('tipo_fabricacion', tipoNum.toString());
                }
            }
            
            // Si categoria_fabricacion está vacía, establecer como N/A
            if (!categoriaFab || categoriaFab === '' || categoriaFab === '0') {
                formData.set('categoria_fabricacion', 'N/A');
            } else {
                // Asegurarse de que sea una de las 4 categorías válidas
                const categoriasValidas = [
                    'Estructura y habilitado',
                    'Transportadores 1',
                    'Transportadores 2',
                    'Proyectos especiales'
                ];
                
                if (categoriasValidas.includes(categoriaFab)) {
                    // Mantener el valor tal cual
                    formData.set('categoria_fabricacion', categoriaFab);
                } else {
                    formData.set('categoria_fabricacion', 'N/A');
                }
            }
            
            console.log('DEBUG - Tipo Fabricación FINAL:', formData.get('tipo_fabricacion'));
            console.log('DEBUG - Categoría Fabricación FINAL:', formData.get('categoria_fabricacion'));
            
            // ============================================================
            // MANEJO DE CAMPOS CONDICIONALES POR PROCESO
            // ============================================================
            
            // Si proceso no es Maquila, eliminar datos de maquila
            if (proceso.value !== 'Maquila') {
                formData.delete('proveedor');
                formData.delete('orden_compra');
            }
            
            // Si proceso no es Ensamble, eliminar ensamble
            if (proceso.value !== 'Ensamble') {
                formData.delete('ensamble');
            }
            
            // DEBUG: Mostrar qué se está enviando
            console.log('=== DATOS A ENVIAR (DESDE JS) ===');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
            console.log('==================================');
            
            const response = await fetch('modules/registrar_inspecciones/InspeccionController.php', {
                method: 'POST',
                body: formData
            });
            
            const responseText = await response.text();

            console.log('=== RESPUESTA DEL SERVIDOR ===');
            console.log(responseText);
            console.log('================================');
            
            // Intentar parsear como JSON
            let result;
            try {
                result = JSON.parse(responseText);
            } catch (parseError) {
                console.error('Error al parsear JSON:', parseError);
                console.error('Respuesta recibida:', responseText);
                throw new Error('El servidor no devolvió JSON válido. Revisa la consola.');
            }
            
            if (result.exito) {
                alert('✅ ' + result.mensaje + (result.datos?.id ? '\nID de inspección: ' + result.datos.id : ''));
                
                // Limpiar formulario después de guardar exitosamente
                form.reset();
                
                tipoFabricacionInput.value = "";
                categoriaFabricacionInput.value = "";
                
                contenedorSubprocesos.classList.add("d-none");
                contenedorSubprocesos.innerHTML = "";
                contenedorMuestra.classList.add("d-none");
                contenedorPruebaPintura.classList.add("d-none");
                contenedorTiposPrueba.classList.add("d-none");
                contenedorEspecial.classList.add("d-none");
                contenedorTiposEspecial.classList.add("d-none");
                contenedorPlantilla.classList.add("d-none");
                contenedorSoldadura.classList.add("d-none");
                contenedorNumeroSoldador.classList.add("d-none");
                contenedorSoldaduraCumple.classList.add("d-none");
                contenedorDiscontinuidades.classList.add("d-none");
                contenedorMaquila.classList.add("d-none");
                contenedorOrdenCompra.classList.add("d-none");
                contenedorEnsamble.classList.add("d-none");
                contenedorAplicaFolio.classList.add("d-none");
                aplicaFolioSelect.value = "";
                
                limpiarFolios();
                
                tiposPruebaChecks().forEach(ch => ch.checked = false);
                tiposEspecialChecks().forEach(ch => ch.checked = false);
                document.querySelectorAll('input[name="discontinuidades[]"]').forEach(ch => ch.checked = false);
                document.querySelectorAll('input[name="validando_plantilla"]').forEach(r => r.checked = false);
                
                fechaInput.value = formatoFecha(new Date());
                
            } else {
                alert('❌ ' + result.mensaje);
            }
            
        } catch (error) {
            console.error('Error completo:', error);
            alert('❌ Error de conexión: ' + error.message + '\nRevisa la consola (F12) para más detalles');
        } finally {
            btnGuardar.disabled = false;
            btnGuardar.innerHTML = textoOriginal;
        }
    });
});

// ================================================================
// FIN DEL SCRIPT
// ================================================================