<?php
/**
 * GESTIÓN DE SOLDADORES
 * Vista principal del módulo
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

// Determinar si el usuario puede editar
$puedeEditar = ($_SESSION['rol'] === 'administrador');

?>

<link rel="stylesheet" href="modules/gestionar_soldadores/gestionar_soldadores.css">

<div class="container">
    <h2 class="mb-2">👨‍🏭 Soldadores</h2>




    <?php if ($puedeEditar): ?>
        <!-- Formulario de Soldador -->
        <div class="card mb-4">
            <div class="card-header">➕ Agregar / ✏️ Editar Soldador</div>
            <div class="card-body">
                <form id="formSoldador" class="row g-3">
                    <input type="hidden" name="soldador_id" id="soldador_id">
                    
                    <!-- Fila 1 - Datos básicos -->
                    <div class="col-md-2">
                        <label class="form-label">Ensamble</label>
                        <select name="ensamble" id="ensamble" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="E1">E1</option>
                            <option value="E2">E2</option>
                            <option value="E3">E3</option>
                            <option value="E4">E4</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Nombre" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" id="apellido" class="form-control" placeholder="Apellido" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Empresa</label>
                        <input type="text" name="empresa" id="empresa" class="form-control" placeholder="Empresa" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Número de soldador</label>
                        <input type="text" name="numero_soldador" id="numero_soldador" class="form-control" placeholder="0000" maxlength="4" pattern="\d{4}" required>
                    </div>

                    <!-- Fila 2 - Tipos de fabricación autorizados -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Tipos de fabricación autorizados</label>
                        <div class="checkbox-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tipos_fabricacion[]" value="1" id="tipo1">
                                <label class="form-check-label" for="tipo1">Tipo 1</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tipos_fabricacion[]" value="2" id="tipo2">
                                <label class="form-check-label" for="tipo2">Tipo 2</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tipos_fabricacion[]" value="3" id="tipo3">
                                <label class="form-check-label" for="tipo3">Tipo 3</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tipos_fabricacion[]" value="4" id="tipo4">
                                <label class="form-check-label" for="tipo4">Tipo 4</label>
                            </div>
                        </div>
                    </div>

                    <!-- TIPO 1: Estructura y habilitado -->
                    <div class="col-12" id="contenedor_fabricacion_1" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <strong>Tipo 1 - Estructura y habilitado</strong>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="fabricacion_1_todos">
                                    <label class="form-check-label fw-bold" for="fabricacion_1_todos">
                                        ✓ Todos los elementos autorizados
                                    </label>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Barandales" id="fab1_1"><label class="form-check-label" for="fab1_1">Barandales</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Vigas" id="fab1_2"><label class="form-check-label" for="fab1_2">Vigas</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Guardas" id="fab1_3"><label class="form-check-label" for="fab1_3">Guardas</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Tapa" id="fab1_4"><label class="form-check-label" for="fab1_4">Tapa</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Escaleras" id="fab1_5"><label class="form-check-label" for="fab1_5">Escaleras</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Paso de gato" id="fab1_6"><label class="form-check-label" for="fab1_6">Paso de gato</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Plataformas" id="fab1_7"><label class="form-check-label" for="fab1_7">Plataformas</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Charolas" id="fab1_8"><label class="form-check-label" for="fab1_8">Charolas</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Columnas" id="fab1_9"><label class="form-check-label" for="fab1_9">Columnas</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Clips" id="fab1_10"><label class="form-check-label" for="fab1_10">Clips</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Yugos" id="fab1_11"><label class="form-check-label" for="fab1_11">Yugos</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Ángulos" id="fab1_12"><label class="form-check-label" for="fab1_12">Ángulos</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Tee´s" id="fab1_13"><label class="form-check-label" for="fab1_13">Tee´s</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Canales" id="fab1_14"><label class="form-check-label" for="fab1_14">Canales</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-1-item" type="checkbox" name="fabricacion_1[]" value="Puertas abatibles" id="fab1_15"><label class="form-check-label" for="fab1_15">Puertas abatibles</label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TIPO 2: Transportadores 1 -->
                    <div class="col-12" id="contenedor_fabricacion_2" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <strong>Tipo 2 - Transportadores 1</strong>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="fabricacion_2_todos">
                                    <label class="form-check-label fw-bold" for="fabricacion_2_todos">
                                        ✓ Todos los elementos autorizados
                                    </label>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-2-item" type="checkbox" name="fabricacion_2[]" value="Track" id="fab2_1"><label class="form-check-label" for="fab2_1">Track</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-2-item" type="checkbox" name="fabricacion_2[]" value="Actuadores" id="fab2_2"><label class="form-check-label" for="fab2_2">Actuadores</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-2-item" type="checkbox" name="fabricacion_2[]" value="Paros" id="fab2_3"><label class="form-check-label" for="fab2_3">Paros</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-2-item" type="checkbox" name="fabricacion_2[]" value="Antibacks" id="fab2_4"><label class="form-check-label" for="fab2_4">Antibacks</label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TIPO 3: Transportadores 2 -->
                    <div class="col-12" id="contenedor_fabricacion_3" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <strong>Tipo 3 - Transportadores 2</strong>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="fabricacion_3_todos">
                                    <label class="form-check-label fw-bold" for="fabricacion_3_todos">
                                        ✓ Todos los elementos autorizados
                                    </label>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Curvas verticales y horizontales" id="fab3_1"><label class="form-check-label" for="fab3_1">Curvas verticales y horizontales</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Volantes" id="fab3_2"><label class="form-check-label" for="fab3_2">Volantes</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Tensor" id="fab3_3"><label class="form-check-label" for="fab3_3">Tensor</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Tracks con cambio de drop (quick drop)" id="fab3_4"><label class="form-check-label" for="fab3_4">Tracks con cambio de drop (quick drop)</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Juntas de Expansión" id="fab3_5"><label class="form-check-label" for="fab3_5">Juntas de Expansión</label></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Cruces" id="fab3_6"><label class="form-check-label" for="fab3_6">Cruces</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Cambiavías" id="fab3_7"><label class="form-check-label" for="fab3_7">Cambiavías</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Tapa flat top" id="fab3_8"><label class="form-check-label" for="fab3_8">Tapa flat top</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Cadena" id="fab3_9"><label class="form-check-label" for="fab3_9">Cadena</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Motrices" id="fab3_10"><label class="form-check-label" for="fab3_10">Motrices</label></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Transferencias" id="fab3_11"><label class="form-check-label" for="fab3_11">Transferencias</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Transportador de rodillos" id="fab3_12"><label class="form-check-label" for="fab3_12">Transportador de rodillos</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Posicionador" id="fab3_13"><label class="form-check-label" for="fab3_13">Posicionador</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-3-item" type="checkbox" name="fabricacion_3[]" value="Gravity roll" id="fab3_14"><label class="form-check-label" for="fab3_14">Gravity roll</label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TIPO 4: Proyectos especiales -->
                    <div class="col-12" id="contenedor_fabricacion_4" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <strong>Tipo 4 - Proyectos especiales</strong>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="fabricacion_4_todos">
                                    <label class="form-check-label fw-bold" for="fabricacion_4_todos">
                                        ✓ Todos los elementos autorizados
                                    </label>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier pintura" id="fab4_1"><label class="form-check-label" for="fab4_1">Carrier pintura</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier cajas" id="fab4_2"><label class="form-check-label" for="fab4_2">Carrier cajas</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier chasis" id="fab4_3"><label class="form-check-label" for="fab4_3">Carrier chasis</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier cabina" id="fab4_4"><label class="form-check-label" for="fab4_4">Carrier cabina</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier de gancho" id="fab4_5"><label class="form-check-label" for="fab4_5">Carrier de gancho</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier body side" id="fab4_6"><label class="form-check-label" for="fab4_6">Carrier body side</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier de motor" id="fab4_7"><label class="form-check-label" for="fab4_7">Carrier de motor</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Carrier de combo" id="fab4_8"><label class="form-check-label" for="fab4_8">Carrier de combo</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Skid" id="fab4_9"><label class="form-check-label" for="fab4_9">Skid</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Turn table" id="fab4_10"><label class="form-check-label" for="fab4_10">Turn table</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Silla ergonomica" id="fab4_11"><label class="form-check-label" for="fab4_11">Silla ergonomica</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Gancho de motores" id="fab4_12"><label class="form-check-label" for="fab4_12">Gancho de motores</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Skillet" id="fab4_13"><label class="form-check-label" for="fab4_13">Skillet</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Elevador" id="fab4_14"><label class="form-check-label" for="fab4_14">Elevador</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="VDL" id="fab4_15"><label class="form-check-label" for="fab4_15">VDL</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Shuttle" id="fab4_16"><label class="form-check-label" for="fab4_16">Shuttle</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Dosificador" id="fab4_17"><label class="form-check-label" for="fab4_17">Dosificador</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Transportadores y Racks Gyptech" id="fab4_18"><label class="form-check-label" for="fab4_18">Transportadores y Racks Gyptech</label></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Dollys" id="fab4_19"><label class="form-check-label" for="fab4_19">Dollys</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Racks" id="fab4_20"><label class="form-check-label" for="fab4_20">Racks</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Manipuladores" id="fab4_21"><label class="form-check-label" for="fab4_21">Manipuladores</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Piezas y/o Ensambles Maquinados" id="fab4_22"><label class="form-check-label" for="fab4_22">Piezas y/o Ensambles Maquinados</label></div>
                                        <div class="form-check"><input class="form-check-input fabricacion-4-item" type="checkbox" name="fabricacion_4[]" value="Otros dispositivos o elementos de transportador" id="fab4_23"><label class="form-check-label" for="fab4_23">Otros dispositivos o elementos</label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Procesos de soldadura -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Procesos de soldadura</label>
                        <div class="checkbox-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="procesos_soldadura[]" value="SMAW" id="smaw">
                                <label class="form-check-label" for="smaw">SMAW</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="procesos_soldadura[]" value="FCAW" id="fcaw">
                                <label class="form-check-label" for="fcaw">FCAW</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="procesos_soldadura[]" value="GMAW" id="gmaw">
                                <label class="form-check-label" for="gmaw">GMAW</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="procesos_soldadura[]" value="GTAW" id="gtaw">
                                <label class="form-check-label" for="gtaw">GTAW</label>
                            </div>
                        </div>
                    </div>

                    <!-- Certificado y Estatus -->
                    <div class="col-md-4">
                        <label class="form-label">Certificado</label>
                        <select name="certificado" id="certificado" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="CERTIFICADO">Certificado</option>
                            <option value="SIN CERTIFICACIÓN">Sin certificación</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Estatus</label>
                        <select name="estatus" id="estatus" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="ACTIVO">Activo</option>
                            <option value="INACTIVO">Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 mt-4">💾 Guardar</button>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-secondary w-100 mt-4" id="btnLimpiar">🧹 Limpiar</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>


    <!-- Filtros de búsqueda -->
    <div class="filtros-container">
        <div class="row g-3">
            <div class="col-12">
                <h5 class="mb-3">🔍 Filtros de Búsqueda</h5>
            </div>
            <div class="col-md-3">
                <label class="form-label">Buscar por nombre</label>
                <input type="text" id="filtroNombre" class="form-control" placeholder="Nombre o apellido">
            </div>
            <div class="col-md-2">
                <label class="form-label">Ensamble</label>
                <select id="filtroEnsamble" class="form-select">
                    <option value="">Todos</option>
                    <option value="E1">E1</option>
                    <option value="E2">E2</option>
                    <option value="E3">E3</option>
                    <option value="E4">E4</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Empresa</label>
                <input type="text" id="filtroEmpresa" class="form-control" placeholder="Empresa">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estatus</label>
                <select id="filtroEstatus" class="form-select">
                    <option value="">Todos</option>
                    <option value="ACTIVO">Activo</option>
                    <option value="INACTIVO">Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-info w-100" id="btnLimpiarFiltros">🧹 Limpiar Filtros</button>
            </div>
        </div>
    </div>

    <!-- Tabla de soldadores -->
    <div class="card">
        <div class="card-header">
            📋 Soldadores Registrados
            <span class="badge bg-primary ms-2" id="contadorSoldadores">0</span>
        </div>
        <div class="card-body p-0">
            <div id="tablaSoldadores"></div>
        </div>
    </div>
</div>

<script src="modules/gestionar_soldadores/gestionar_soldadores.js"></script>