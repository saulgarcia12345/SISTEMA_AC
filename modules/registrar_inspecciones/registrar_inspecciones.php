<?php
/**
 * ================================================================
 * MÓDULO: REGISTRO DE INSPECCIONES
 * ================================================================
 * Descripción: Formulario para registrar inspecciones de calidad
 * Acceso: Solo administradores
 * ================================================================
 */


// -------------------- VALIDACIÓN DE SESIÓN --------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}

if (!in_array($_SESSION['rol'], ['administrador', 'inspector'])) {
    header('Location: ../../login.php');
    exit;
}

?>

<!-- ==================== ESTILOS ==================== -->
<link rel="stylesheet" href="modules/registrar_inspecciones/registrar_inspecciones.css">

<!-- ==================== CONTENEDOR PRINCIPAL ==================== -->
<div class="container">
    <h2 class="mb-2">✏️ Registrar Inspecciones</h2>

    <!-- ==================== TARJETA DE FORMULARIO ==================== -->
    <div class="card mb-4">
        <div class="card-header">📋 Ingresa los datos de la inspeccion</div>
        <div class="card-body">
            
            <form id="formInspeccion" class="row g-3">
                
                <!-- 
                ================================================================
                SECCIÓN 0: CAMPOS OCULTOS (Hidden Fields)
                ================================================================
                Estos campos almacenan datos que se envían al servidor pero no
                son visibles ni editables por el usuario
                ================================================================
                -->
                <input type="hidden" name="inspeccion_id" id="inspeccion_id">
                <input type="hidden" name="inspector" value="<?= $_SESSION['usuario'] ?>">
                <input type="hidden" name="tipo_fabricacion" id="tipo_fabricacion">
                <input type="hidden" name="categoria_fabricacion" id="categoria_fabricacion">
                
                <!-- 
                ================================================================
                SECCIÓN 1: PROCESO PRINCIPAL Y SUBPROCESOS
                ================================================================
                -->
                
                <!-- Selector de Proceso Principal -->
                <div class="col-md-3">
                    <label for="proceso" class="form-label fw-bold">Selecciona el proceso principal</label>
                    <select name="proceso" id="proceso" class="form-select" required>
                        <option value="">Seleccione Proceso</option>
                        <option value="Corte y Doblez">Corte y Doblez</option>
                        <option value="Maquinado">Maquinado</option>
                        <option value="Ensamble">Ensamble</option>
                        <option value="Pintura">Pintura</option>
                        <option value="Maquila">Maquila</option>
                    </select>
                </div>

                <!-- Subprocesos dinámicos (se cargan según el proceso seleccionado) -->
                <div class="col-md-3 d-none" id="contenedorSubprocesos"></div>

                <!-- 
                ================================================================
                SECCIÓN 2: CONTROLES ESPECIALES POR PROCESO
                ================================================================
                Estos campos aparecen condicionalmente según el proceso seleccionado
                ================================================================
                -->
                
                <!-- 2.1: Control de Muestra (CNC) -->
                <div class="col-md-3 d-none" id="contenedorMuestra">
                    <label for="aplica_muestra_select" class="form-label fw-bold">¿Aplica muestra?</label>
                    <select name="aplica_muestra_select" id="aplica_muestra_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <!-- 2.2: Control de Prueba (Pintura) -->
                <div class="col-md-3 d-none" id="contenedorPruebaPintura">
                    <label for="aplica_prueba_select" class="form-label fw-bold">¿Aplica prueba?</label>
                    <select name="aplica_prueba_select" id="aplica_prueba_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <!-- 2.3: Tipos de Prueba (Pintura) -->
                <div class="col-md-3 d-none" id="contenedorTiposPrueba">
                    <label class="form-label fw-bold">Tipos de prueba:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tipos_prueba[]" value="Espesor" id="pruebaEspesor">
                        <label class="form-check-label" for="pruebaEspesor">Espesor</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tipos_prueba[]" value="Adherencia" id="pruebaAdherencia">
                        <label class="form-check-label" for="pruebaAdherencia">Adherencia</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tipos_prueba[]" value="Destructiva" id="pruebaDestructiva">
                        <label class="form-check-label" for="pruebaDestructiva">Destructiva</label>
                    </div>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 3: FECHA Y HORARIOS
                ================================================================
                -->
                <div class="col-md-3">
                    <label for="fecha" class="form-label fw-bold">Selecciona la fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                
                <div class="col-md-3">
                    <label for="hora_inicio" class="form-label fw-bold">Hora de inicio</label>
                    <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" required>
                </div>
                
                <div class="col-md-3">
                    <label for="hora_fin" class="form-label fw-bold">Hora de término</label>
                    <input type="time" name="hora_fin" id="hora_fin" class="form-control" required>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 4: CÓDIGOS DE IDENTIFICACIÓN
                ================================================================
                -->
                <div class="col-md-3">
                    <label for="gic" class="form-label fw-bold">Ingresa el GIC</label>
                    <input type="text" name="gic" id="gic" class="form-control" placeholder="GIC" 
                        maxlength="4" pattern="\d{1,4}" required
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,4)">
                </div>
                
                <div class="col-md-3">
                    <label for="ib" class="form-label fw-bold">Ingresa el IB</label>
                    <input type="text" name="ib" id="ib" class="form-control" placeholder="IB" 
                        maxlength="4" pattern="\d{1,4}" required
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,4)">
                </div>

                <!-- 
                ================================================================
                SECCIÓN 5: VALIDACIÓN DE PLANTILLA
                ================================================================
                -->
                <div class="col-md-3 d-none" id="contenedorPlantilla">
                    <label class="form-label fw-bold">¿Se validó plantilla?</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="validando_plantilla" id="plantillaSi" value="Si">
                        <label class="form-check-label" for="plantillaSi">Sí</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="validando_plantilla" id="plantillaNo" value="No">
                        <label class="form-check-label" for="plantillaNo">No</label>
                    </div>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 6: SUBCATEGORÍA DE INSPECCIÓN
                ================================================================
                -->
                <div class="col-md-3">
                    <label for="subcategoria" class="form-label fw-bold">Selecciona lo que inspeccionaste</label>
                    <select name="subcategoria" id="subcategoria" class="form-select" required>
                        <option value="">Se inspeccionó</option>
                    </select>
                </div>

                <!-- 6.1: Tipo de Inspección (Piezas o Ensamble) -->
                <div class="col-md-3">
                    <label for="tipo_inspeccion" class="form-label fw-bold">¿Revisé piezas o ensamble?</label>
                    <select name="tipo_inspeccion" id="tipo_inspeccion" class="form-select" required>
                        <option value="">Seleccione</option>
                        <option value="Piezas">Piezas</option>
                        <option value="Ensamble">Ensamble</option>
                    </select>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 7: PRUEBAS ESPECIALES
                ================================================================
                -->
                
                <!-- 7.1: Selector de Prueba Especial -->
                <div class="col-md-3 d-none" id="contenedorEspecial">
                    <label for="aplica_especial_select" class="form-label fw-bold">¿Aplica prueba especial?</label>
                    <select name="aplica_especial_select" id="aplica_especial_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <!-- 7.2: Tipos de Prueba Especial -->
                <div class="col-12 d-none" id="contenedorTiposEspecial">
                    <div class="card">
                        <div class="card-header">
                            <strong>🔬 Tipos de prueba especial</strong>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Columna 1 -->
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Dureza" id="especialDureza">
                                        <label class="form-check-label" for="especialDureza">Dureza</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Funcionamiento" id="especialFuncionamiento">
                                        <label class="form-check-label" for="especialFuncionamiento">Funcionamiento</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Líquidos penetrantes" id="especialLiquidos">
                                        <label class="form-check-label" for="especialLiquidos">Líquidos penetrantes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Partículas magnéticas" id="especialParticulas">
                                        <label class="form-check-label" for="especialParticulas">Partículas magnéticas</label>
                                    </div>
                                </div>
                                
                                <!-- Columna 2 -->
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Ultrasonido" id="especialUltrasonido">
                                        <label class="form-check-label" for="especialUltrasonido">Ultrasonido</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Excentricidad" id="especialExcentricidad">
                                        <label class="form-check-label" for="especialExcentricidad">Excentricidad</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Relevado de esfuerzos" id="especialRelevado">
                                        <label class="form-check-label" for="especialRelevado">Relevado de esfuerzos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Torque" id="especialTorque">
                                        <label class="form-check-label" for="especialTorque">Torque</label>
                                    </div>
                                </div>
                                
                                <!-- Columna 3 -->
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Presión" id="especialPresion">
                                        <label class="form-check-label" for="especialPresion">Presión</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="CMM" id="especialCMM">
                                        <label class="form-check-label" for="especialCMM">CMM</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Go/ No-Go" id="especialGoNoGo">
                                        <label class="form-check-label" for="especialGoNoGo">Go/ No-Go</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Checking Fixture" id="especialFixture">
                                        <label class="form-check-label" for="especialFixture">Checking Fixture</label>
                                    </div>
                                </div>
                                
                                <!-- Columna 4 -->
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Muestra cliente" id="especialCliente">
                                        <label class="form-check-label" for="especialCliente">Muestra cliente</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipos_especial[]" value="Otro" id="especialOtro">
                                        <label class="form-check-label" for="especialOtro">Otro</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 10: ÁREA DE ENSAMBLE
                ================================================================
                -->
                <div class="col-md-3 d-none" id="contenedorEnsamble">
                    <label for="ensamble" class="form-label fw-bold">Selecciona Ensamble</label>
                    <select id="ensamble" name="ensamble" class="form-select">
                        <option value="">-- Selecciona --</option>
                        <option value="E1">Ensamble 1</option>
                        <option value="E2">Ensamble 2</option>
                        <option value="E3">Ensamble 3</option>
                        <option value="E4">Ensamble 4</option>
                    </select>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 7.1: CONTROLES DE SOLDADURA
                ================================================================
                -->
                
                <!-- 7.1.1: Selector de Soldadura -->
                <div class="col-md-3 d-none" id="contenedorSoldadura">
                    <label for="aplica_soldadura_select" class="form-label fw-bold">¿Aplica soldadura?</label>
                    <select name="aplica_soldadura_select" id="aplica_soldadura_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <!-- 7.1.2: Selector de Soldador -->
                <div class="col-md-3 d-none" id="contenedorNumeroSoldador">
                    <label for="numero_soldador" class="form-label fw-bold">Soldador</label>
                    <select name="numero_soldador" id="numero_soldador" class="form-select">
                        <option value="">Seleccione soldador</option>
                    </select>
                </div>

                <!-- 7.1.3: Cumplimiento de Soldadura -->
                <div class="col-md-3 d-none" id="contenedorSoldaduraCumple">
                    <label for="soldadura_cumple_select" class="form-label fw-bold">¿La soldadura cumple?</label>
                    <select name="soldadura_cumple_select" id="soldadura_cumple_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí cumple</option>
                        <option value="no">No cumple</option>
                    </select>
                </div>

                <!-- 7.1.4: Discontinuidades de Soldadura -->
                <div class="col-12 d-none" id="contenedorDiscontinuidades">
                    <div class="card">
                        <div class="card-header">
                            <strong>⚠️ Discontinuidades encontradas</strong>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Columna 1 -->
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="SIE" id="discSIE">
                                        <label class="form-check-label" for="discSIE">SIE - Sin inclusiones de escoria</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="SO" id="discSO">
                                        <label class="form-check-label" for="discSO">SO - Sin socavado</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="FC" id="discFC">
                                        <label class="form-check-label" for="discFC">FC - Fusión completa</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="TR" id="discTR">
                                        <label class="form-check-label" for="discTR">TR - Sin traslape</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="GA" id="discGA">
                                        <label class="form-check-label" for="discGA">GA - Sin golpes de arco</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="RE" id="discRE">
                                        <label class="form-check-label" for="discRE">RE - Buen remate</label>
                                    </div>
                                </div>
                                
                                <!-- Columna 2 -->
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="PF/MR" id="discPFMR">
                                        <label class="form-check-label" for="discPFMR">PF/MR - Sin puntos fríos</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="PO" id="discPO">
                                        <label class="form-check-label" for="discPO">PO - Sin porosidad</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="GR" id="discGR">
                                        <label class="form-check-label" for="discGR">GR - Sin grietas</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="ES" id="discES">
                                        <label class="form-check-label" for="discES">ES - Estandarización</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="LI" id="discLI">
                                        <label class="form-check-label" for="discLI">LI - Limpieza</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="EM" id="discEM">
                                        <label class="form-check-label" for="discEM">EM - Estado del material</label>
                                    </div>
                                </div>
                                
                                <!-- Columna 3 -->
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="GT" id="discGT">
                                        <label class="form-check-label" for="discGT">GT - Garganta</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="PI" id="discPI">
                                        <label class="form-check-label" for="discPI">PI - Pierna</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="SI" id="discSI">
                                        <label class="form-check-label" for="discSI">SI - Simbología</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="MA" id="discMA">
                                        <label class="form-check-label" for="discMA">MA - Material de aporte</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="discontinuidades[]" value="PU" id="discPU">
                                        <label class="form-check-label" for="discPU">PU - Sin pulir cuando no aplique</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 8: CANTIDADES DE INSPECCIÓN
                ================================================================
                Registro de resultados cuantitativos de la inspección
                ================================================================
                -->
                <div class="col-md-2">
                    <label for="cantidad" class="form-label fw-bold">Cantidad revisadas</label>
                    <input type="number" name="cantidad" id="cantidad" class="form-control" placeholder="Cantidad" required>
                </div>
                
                <div class="col-md-2">
                    <label for="cantidad_liberado" class="form-label fw-bold">Cantidad liberadas</label>
                    <input type="number" name="cantidad_liberado" id="cantidad_liberado" class="form-control" placeholder="Liberado">
                </div>
                
                <div class="col-md-2">
                    <label for="cantidad_pnc" class="form-label fw-bold">Cantidad en PNC</label>
                    <input type="number" name="cantidad_pnc" id="cantidad_pnc" class="form-control" placeholder="PNC">
                </div>
                
                <div class="col-md-2">
                    <label for="cantidad_retrabajo" class="form-label fw-bold">Cantidad de retrabajo</label>
                    <input type="number" name="cantidad_retrabajo" id="cantidad_retrabajo" class="form-control" placeholder="Retrabajo">
                </div>
                
                <div class="col-md-2">
                    <label for="cantidad_reproceso" class="form-label fw-bold">Cantidad de reproceso</label>
                    <input type="number" name="cantidad_reproceso" id="cantidad_reproceso" class="form-control" placeholder="Reproceso">
                </div>
                
                <div class="col-md-2">
                    <label for="cantidad_concesion" class="form-label fw-bold">Cantidad LBC</label>
                    <input type="number" name="cantidad_concesion" id="cantidad_concesion" class="form-control" placeholder="LBC">
                </div>

                <!-- 
                ================================================================
                SECCIÓN 9: GESTIÓN DE FOLIOS
                ================================================================
                -->
                
                <!-- 9.1: Selector de Aplicación de Folio -->
                <div class="col-md-3 d-none" id="contenedorAplicaFolio">
                    <label for="aplica_folio_select" class="form-label fw-bold">¿Aplica folio?</label>
                    <select name="aplica_folio_select" id="aplica_folio_select" class="form-select">
                        <option value="">Seleccione</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>
                
                <!-- 9.2: Contenedor de Folios Dinámicos -->
                <div class="col-12 d-none" id="contenedorFolios">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><strong>📋 Folios</strong></span>
                            <button type="button" class="btn btn-sm btn-primary" id="btnAgregarFolio">+ Agregar Folio</button>
                        </div>
                        <div class="card-body" id="listaFolios">
                            <!-- Los folios se agregan dinámicamente aquí -->
                        </div>
                    </div>
                </div>

                <!-- 
                ================================================================
                SECCIÓN 9.1: DATOS DE MAQUILA
                ================================================================
                -->
                <div class="col-md-6 d-none" id="contenedorMaquila">
                    <label for="proveedor" class="form-label fw-bold">Nombre del proveedor</label>
                    <input type="text" name="proveedor" id="proveedor" class="form-control" placeholder="Ingrese el nombre del proveedor">
                </div>
                
                <div class="col-md-3 d-none" id="contenedorOrdenCompra">
                    <label for="orden_compra" class="form-label fw-bold">Orden de compra</label>
                    <input type="number" name="orden_compra" id="orden_compra" class="form-control" placeholder="00000"
                        min="1" max="99999" step="1"
                        oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,5)">

                </div>

                

                <!-- 
                ================================================================
                SECCIÓN 11: BOTONES DE ACCIÓN
                ================================================================
                -->
                <div class="col-12">
                    <hr class="my-4">
                </div>
                
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">💾 Guardar</button>
                </div>
                
                <div class="col-md-3">
                    <button type="button" class="btn btn-secondary w-100" id="btnLimpiar">🧹 Limpiar</button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<!-- ==================== SCRIPTS ==================== -->
<script src="modules/registrar_inspecciones/registrar_inspecciones.js"></script>