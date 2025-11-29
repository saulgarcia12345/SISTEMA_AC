<?php
/**
 * ================================================================
 * MODELO: INSPECCIONES
 * ================================================================
 * Descripción: Maneja las operaciones de base de datos para inspecciones
 * Tabla principal: inspecciones
 * Tabla relacionada: inspecciones_folios
 * ================================================================
 */

class InspeccionModel {
    
    private $conexion;
    
    /**
     * Constructor - Inicializa la conexión a la base de datos
     */
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    // ================================================================
    // MÉTODO PRINCIPAL: CREAR INSPECCIÓN COMPLETA
    // ================================================================
    
    /**
     * Crea una nueva inspección con sus folios asociados
     * @param array $datos - Datos de la inspección
     * @param array $folios - Array de folios (opcional)
     * @return array - ['exito' => bool, 'mensaje' => string, 'datos' => array]
     */
    public function crearInspeccion($datos, $folios = []) {
        try {
            // Iniciar transacción
            $this->conexion->begin_transaction();
            
            // 1. Obtener ID del inspector
            $inspector_id = $this->obtenerInspectorId($datos['inspector']);
            if (!$inspector_id) {
                throw new Exception("Inspector no encontrado");
            }
            
            // 2. Obtener ID del soldador (si aplica)
            $soldador_id = null;
            if (isset($datos['numero_soldador']) && !empty($datos['numero_soldador']) && $datos['numero_soldador'] !== 'N/A') {
                $soldador_id = $this->obtenerSoldadorId($datos['numero_soldador']);
            }
            
            // 3. Preparar datos para inserción
            $datosInspeccion = $this->prepararDatosInspeccion($datos, $inspector_id, $soldador_id);
            
            // 4. Insertar inspección
            $inspeccion_id = $this->insertarInspeccion($datosInspeccion);
            
            if (!$inspeccion_id) {
                throw new Exception("Error al insertar la inspección");
            }
            
            // 5. Insertar folios (si existen)
            if (!empty($folios) && is_array($folios)) {
                $this->insertarFolios($inspeccion_id, $folios);
            }
            
            // Confirmar transacción
            $this->conexion->commit();
            
            return [
                'exito' => true,
                'mensaje' => 'Inspección registrada correctamente',
                'datos' => [
                    'id' => $inspeccion_id,
                    'inspector_id' => $inspector_id,
                    'soldador_id' => $soldador_id,
                    'total_folios' => count($folios)
                ]
            ];
            
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->conexion->rollback();
            
            return [
                'exito' => false,
                'mensaje' => 'Error al registrar inspección: ' . $e->getMessage(),
                'datos' => null
            ];
        }
    }
    
    // ================================================================
    // MÉTODOS AUXILIARES - OBTENCIÓN DE IDs
    // ================================================================
    
    /**
     * Obtiene el ID del inspector por su nombre de usuario
     */
    private function obtenerInspectorId($usuario) {
        $stmt = $this->conexion->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($fila = $resultado->fetch_assoc()) {
            return $fila['id'];
        }
        
        return null;
    }
    
    /**
     * Obtiene el ID del soldador por su número
     */
    private function obtenerSoldadorId($numero_soldador) {
        $stmt = $this->conexion->prepare("SELECT id FROM soldadores WHERE numero_soldador = ? LIMIT 1");
        $stmt->bind_param("s", $numero_soldador);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($fila = $resultado->fetch_assoc()) {
            return $fila['id'];
        }
        
        return null;
    }

    private function calcularDuracionMinutos($hora_inicio, $hora_fin) {
        try {
            $inicio = new DateTime($hora_inicio);
            $fin = new DateTime($hora_fin);
            
            $diferencia = $inicio->diff($fin);
            
            // Convertir a minutos totales
            $minutos = ($diferencia->h * 60) + $diferencia->i;
            
            // Si la hora fin es menor que la inicio (cruza medianoche), sumar 24 horas
            if ($fin < $inicio) {
                $minutos += (24 * 60);
            }
            
            return $minutos;
            
        } catch (Exception $e) {
            error_log("Error al calcular duración: " . $e->getMessage());
            return 0;
        }
    }



    /**
    * Calcula el tipo de horario (normal o extra) basado en la fecha y horas de inspección
    * 
    * Reglas de horario NORMAL:
    * - Lunes a Viernes: 8:00 AM - 2:00 PM y 3:30 PM - 6:00 PM
    * - Sábado: 8:00 AM - 1:00 PM
    * - Domingo: Siempre EXTRA
    * - Cualquier minuto fuera de estos rangos: EXTRA
    * 
    * @param string $fecha - Fecha en formato Y-m-d
    * @param string $hora_inicio - Hora de inicio en formato H:i:s
    * @param string $hora_fin - Hora de fin en formato H:i:s
    * @return string - 'normal' o 'extra'
    */
    private function calcularTipoHorario($fecha, $hora_inicio, $hora_fin) {
        try {
            // Crear objetos DateTime
            $fechaObj = new DateTime($fecha);
            $inicioObj = new DateTime($fecha . ' ' . $hora_inicio);
            $finObj = new DateTime($fecha . ' ' . $hora_fin);
            
            // Obtener el día de la semana (1=Lunes, 7=Domingo)
            $diaSemana = (int)$fechaObj->format('N');
            
            // DOMINGO: Siempre es horario extra
            if ($diaSemana === 7) {
                error_log("Tipo horario: EXTRA (Domingo)");
                return 'extra';
            }
            
            // Definir rangos de horario normal según el día
            $rangosNormales = [];
            
            if ($diaSemana >= 1 && $diaSemana <= 5) {
                // LUNES A VIERNES: 8:00-14:00 y 15:30-18:00
                $rangosNormales = [
                    [
                        'inicio' => new DateTime($fecha . ' 08:00:00'),
                        'fin' => new DateTime($fecha . ' 14:00:00')
                    ],
                    [
                        'inicio' => new DateTime($fecha . ' 15:30:00'),
                        'fin' => new DateTime($fecha . ' 18:00:00')
                    ]
                ];
            } elseif ($diaSemana === 6) {
                // SÁBADO: 8:00-13:00
                $rangosNormales = [
                    [
                        'inicio' => new DateTime($fecha . ' 08:00:00'),
                        'fin' => new DateTime($fecha . ' 13:00:00')
                    ]
                ];
            }
            
            // Verificar si TODO el intervalo de inspección cae dentro de horario normal
            foreach ($rangosNormales as $rango) {
                // Verificar si la inspección está completamente dentro de este rango
                if ($inicioObj >= $rango['inicio'] && $finObj <= $rango['fin']) {
                    error_log("Tipo horario: NORMAL (Dentro del rango " . 
                            $rango['inicio']->format('H:i') . "-" . 
                            $rango['fin']->format('H:i') . ")");
                    return 'normal';
                }
            }
            
            // Si llegamos aquí, significa que:
            // - La inspección NO está completamente dentro de un rango normal
            // - O se desfasa aunque sea 1 minuto
            error_log("Tipo horario: EXTRA (Fuera de rangos normales o desfasado)");
            error_log("Inicio: " . $inicioObj->format('H:i:s'));
            error_log("Fin: " . $finObj->format('H:i:s'));
            error_log("Día: " . $diaSemana);
            
            return 'extra';
            
        } catch (Exception $e) {
            error_log("Error al calcular tipo de horario: " . $e->getMessage());
            // En caso de error, retornar 'extra' por seguridad
            return 'extra';
        }
    }




    /**
     * Verifica si el soldador está autorizado para soldar la subcategoría específica
     * @param int $soldador_id - ID del soldador
     * @param int $tipo_fabricacion - Tipo de fabricación (1-4)
     * @param string $subcategoria - Subcategoría exacta a verificar
     * @return string - 'si', 'no', o 'N/A' si no hay soldador
     */
    private function verificarSoldadorAutorizado($soldador_id, $tipo_fabricacion, $subcategoria) {
        // Si no hay soldador, tipo de fabricación, o subcategoría, retornar N/A
        if (!$soldador_id || $tipo_fabricacion == 0 || empty($subcategoria)) {
            return 'N/A';
        }
        
        try {
            // Consultar las autorizaciones del soldador
            $sql = "SELECT fabricacion_1, fabricacion_2, fabricacion_3, fabricacion_4 
                    FROM soldadores 
                    WHERE id = ? 
                    LIMIT 1";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $soldador_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($fila = $resultado->fetch_assoc()) {
                // Determinar qué campo revisar según el tipo de fabricación
                $campo_fabricacion = 'fabricacion_' . $tipo_fabricacion;
                
                if (isset($fila[$campo_fabricacion])) {
                    $autorizaciones = $fila[$campo_fabricacion];
                    
                    // Si el campo está vacío o NULL, no está autorizado
                    if (empty($autorizaciones) || $autorizaciones === null) {
                        error_log("Soldador ID $soldador_id - Campo $campo_fabricacion VACÍO - NO AUTORIZADO");
                        return 'no';
                    }
                    
                    // CRÍTICO: Verificar si la subcategoría específica está en las autorizaciones
                    // Las subcategorías pueden estar separadas por comas, saltos de línea, o ser una lista
                    
                    // Normalizar el texto: convertir a minúsculas y quitar espacios extras
                    $autorizaciones_lower = mb_strtolower(trim($autorizaciones), 'UTF-8');
                    $subcategoria_lower = mb_strtolower(trim($subcategoria), 'UTF-8');
                    
                    // Dividir las autorizaciones por diferentes separadores posibles
                    // Puede ser: "Barandales, Vigas" o "Barandales\nVigas" o "Barandales;Vigas"
                    $separadores = [',', ';', "\n", "\r\n", '|'];
                    
                    // Reemplazar todos los separadores por comas
                    $autorizaciones_normalizadas = str_replace($separadores, ',', $autorizaciones_lower);
                    
                    // Dividir en array y limpiar espacios
                    $subcategorias_autorizadas = array_map('trim', explode(',', $autorizaciones_normalizadas));
                    
                    // Verificar si la subcategoría está en el array
                    $esta_autorizado = in_array($subcategoria_lower, $subcategorias_autorizadas);
                    
                    // DEBUG: Mostrar lo que se está comparando
                    error_log("=== VERIFICACIÓN DE AUTORIZACIÓN ===");
                    error_log("Soldador ID: $soldador_id");
                    error_log("Campo verificado: $campo_fabricacion");
                    error_log("Subcategoría buscada: '$subcategoria' (normalizada: '$subcategoria_lower')");
                    error_log("Autorizaciones del soldador: '$autorizaciones'");
                    error_log("Subcategorías autorizadas (array): " . print_r($subcategorias_autorizadas, true));
                    error_log("¿Está autorizado?: " . ($esta_autorizado ? 'SÍ' : 'NO'));
                    error_log("====================================");
                    
                    return $esta_autorizado ? 'si' : 'no';
                }
            }
            
            error_log("Soldador ID $soldador_id - NO ENCONTRADO en la base de datos");
            return 'no';
            
        } catch (Exception $e) {
            error_log("Error al verificar autorización del soldador: " . $e->getMessage());
            return 'N/A';
        }
    }
    
    // ================================================================
    // MÉTODOS DE PREPARACIÓN DE DATOS
    // ================================================================
    

    private function prepararDatosInspeccion($datos, $inspector_id, $soldador_id) {
        
        // DEBUG: Mostrar qué llega a la función
        error_log("=== DATOS EN prepararDatosInspeccion ===");
        error_log("tipo_fabricacion recibido: " . ($datos['tipo_fabricacion'] ?? 'NO EXISTE'));
        error_log("categoria_fabricacion recibido: " . ($datos['categoria_fabricacion'] ?? 'NO EXISTE'));
        error_log("subcategoria recibida: " . ($datos['subcategoria'] ?? 'NO EXISTE'));
        error_log("==========================================");
        
        // Procesar tipo_fabricacion
        $tipo_fabricacion = 0;
        if (isset($datos['tipo_fabricacion']) && $datos['tipo_fabricacion'] !== '' && $datos['tipo_fabricacion'] !== '0') {
            $tipo_fabricacion = (int)$datos['tipo_fabricacion'];
            if ($tipo_fabricacion < 1 || $tipo_fabricacion > 4) {
                $tipo_fabricacion = 0;
            }
        }
        
        // Procesar categoria_fabricacion
        $categoria_fabricacion = 'N/A';
        if (isset($datos['categoria_fabricacion']) && $datos['categoria_fabricacion'] !== '' && $datos['categoria_fabricacion'] !== '0') {
            $categorias_validas = [
                'Estructura y habilitado',
                'Transportadores 1',
                'Transportadores 2',
                'Proyectos especiales'
            ];
            
            if (in_array($datos['categoria_fabricacion'], $categorias_validas)) {
                $categoria_fabricacion = $datos['categoria_fabricacion'];
            }
        }
        
        // Obtener subcategoría
        $subcategoria = $datos['subcategoria'] ?? '';
        
        // ============================================================
        // CALCULAR DURACIÓN DE LA INSPECCIÓN
        // ============================================================
        $duracion_minutos = $this->calcularDuracionMinutos(
            $datos['hora_inicio'] ?? '00:00:00',
            $datos['hora_fin'] ?? '00:00:00'
        );
        
        // ============================================================
        // NUEVO: CALCULAR TIPO DE HORARIO (normal o extra)
        // ============================================================
        $tipo_horario = $this->calcularTipoHorario(
            $datos['fecha'] ?? date('Y-m-d'),
            $datos['hora_inicio'] ?? '00:00:00',
            $datos['hora_fin'] ?? '00:00:00'
        );
        
        // ============================================================
        // VERIFICAR SI EL SOLDADOR ESTÁ AUTORIZADO
        // ============================================================
        $soldador_autorizado = $this->verificarSoldadorAutorizado(
            $soldador_id,
            $tipo_fabricacion,
            $subcategoria
        );
        
        error_log("tipo_fabricacion PROCESADO: " . $tipo_fabricacion);
        error_log("categoria_fabricacion PROCESADO: " . $categoria_fabricacion);
        error_log("subcategoria PROCESADA: " . $subcategoria);
        error_log("duracion_minutos CALCULADO: " . $duracion_minutos);
        error_log("tipo_horario CALCULADO: " . $tipo_horario);
        error_log("soldador_autorizado VERIFICADO: " . $soldador_autorizado);
        
        return [
            // IDs de relación
            'inspector_id' => $inspector_id,
            'soldador_id' => $soldador_id,
            'soldador_autorizado' => $soldador_autorizado,
            
            // Proceso y subprocesos
            'proceso' => $datos['proceso'] ?? '',
            'subproceso_nivel_1' => $datos['subproceso_nivel_1'] ?? 'N/A',
            'subproceso_nivel_2' => $datos['subproceso_nivel_2'] ?? 'N/A',
            
            // Fecha y hora
            'fecha' => $datos['fecha'] ?? date('Y-m-d'),
            'hora_inicio' => $datos['hora_inicio'] ?? '00:00:00',
            'hora_fin' => $datos['hora_fin'] ?? '00:00:00',
            'duracion_minutos' => $duracion_minutos,
            'tipo_horario' => $tipo_horario, // NUEVO CAMPO
            
            // Códigos de identificación
            'gic' => $datos['gic'] ?? '',
            'ib' => $datos['ib'] ?? '',
            
            // Subcategoría e inspección
            'subcategoria' => $subcategoria,
            'tipo_fabricacion' => $tipo_fabricacion,
            'categoria_fabricacion' => $categoria_fabricacion,
            'tipo_inspeccion' => $datos['tipo_inspeccion'] ?? '',
            
            // Controles especiales - CNC
            'aplica_muestra_select' => $datos['aplica_muestra_select'] ?? 'N/A',
            
            // Controles especiales - Pintura
            'aplica_prueba_select' => $datos['aplica_prueba_select'] ?? 'N/A',
            'tipos_prueba' => $this->prepararArrayJSON($datos, 'tipos_prueba'),
            
            // Validación de plantilla
            'validando_plantilla' => $datos['validando_plantilla'] ?? 'N/A',
            
            // Pruebas especiales
            'aplica_especial_select' => $datos['aplica_especial_select'] ?? 'N/A',
            'tipos_especial' => $this->prepararArrayJSON($datos, 'tipos_especial'),
            
            // Soldadura
            'aplica_soldadura_select' => $datos['aplica_soldadura_select'] ?? 'N/A',
            'numero_soldador' => $datos['numero_soldador'] ?? 'N/A',
            'soldadura_cumple_select' => $datos['soldadura_cumple_select'] ?? 'N/A',
            'discontinuidades' => $this->prepararArrayJSON($datos, 'discontinuidades'),
            
            // Cantidades
            'cantidad' => isset($datos['cantidad']) && $datos['cantidad'] !== '' ? (int)$datos['cantidad'] : 0,
            'cantidad_liberado' => isset($datos['cantidad_liberado']) && $datos['cantidad_liberado'] !== '' ? (int)$datos['cantidad_liberado'] : 0,
            'cantidad_pnc' => isset($datos['cantidad_pnc']) && $datos['cantidad_pnc'] !== '' ? (int)$datos['cantidad_pnc'] : 0,
            'cantidad_retrabajo' => isset($datos['cantidad_retrabajo']) && $datos['cantidad_retrabajo'] !== '' ? (int)$datos['cantidad_retrabajo'] : 0,
            'cantidad_reproceso' => isset($datos['cantidad_reproceso']) && $datos['cantidad_reproceso'] !== '' ? (int)$datos['cantidad_reproceso'] : 0,
            'cantidad_concesion' => isset($datos['cantidad_concesion']) && $datos['cantidad_concesion'] !== '' ? (int)$datos['cantidad_concesion'] : 0,
            
            // Folios
            'aplica_folio_select' => $datos['aplica_folio_select'] ?? 'N/A',
            
            // Maquila
            'proveedor' => $datos['proveedor'] ?? 'N/A',
            'orden_compra' => isset($datos['orden_compra']) && $datos['orden_compra'] !== '' ? (int)$datos['orden_compra'] : 0,
            
            // Ensamble
            'ensamble' => $datos['ensamble'] ?? 'N/A'
        ];
    }
    
    /**
     * Prepara arrays para almacenarlos como JSON
     */
    private function prepararArrayJSON($datos, $campo) {
        if (isset($datos[$campo]) && is_array($datos[$campo]) && count($datos[$campo]) > 0) {
            return json_encode($datos[$campo], JSON_UNESCAPED_UNICODE);
        }
        return null;
    }
    
    // ================================================================
    // MÉTODOS DE INSERCIÓN
    // ================================================================

    
    private function insertarInspeccion($datos) {
        $sql = "INSERT INTO inspecciones (
            inspector_id,
            soldador_id,
            soldador_autorizado,
            proceso,
            subproceso_nivel_1,
            subproceso_nivel_2,
            fecha,
            hora_inicio,
            hora_fin,
            duracion_minutos,
            tipo_horario,
            gic,
            ib,
            subcategoria,
            tipo_fabricacion,
            categoria_fabricacion,
            tipo_inspeccion,
            aplica_muestra_select,
            aplica_prueba_select,
            tipos_prueba,
            validando_plantilla,
            aplica_especial_select,
            tipos_especial,
            aplica_soldadura_select,
            numero_soldador,
            soldadura_cumple_select,
            discontinuidades,
            cantidad,
            cantidad_liberado,
            cantidad_pnc,
            cantidad_retrabajo,
            cantidad_reproceso,
            cantidad_concesion,
            aplica_folio_select,
            proveedor,
            orden_compra,
            ensamble
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conexion->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Error al preparar consulta: " . $this->conexion->error);
        }
        
        // DEBUG: Mostrar valores ANTES de bind_param
        error_log("=== VALORES ANTES DE BIND_PARAM ===");
        error_log("1. inspector_id (i): " . $datos['inspector_id']);
        error_log("2. soldador_id (i): " . ($datos['soldador_id'] ?? 'NULL'));
        error_log("3. soldador_autorizado (s): " . $datos['soldador_autorizado']);
        error_log("4. proceso (s): " . $datos['proceso']);
        error_log("5. subproceso_nivel_1 (s): " . $datos['subproceso_nivel_1']);
        error_log("6. subproceso_nivel_2 (s): " . $datos['subproceso_nivel_2']);
        error_log("7. fecha (s): " . $datos['fecha']);
        error_log("8. hora_inicio (s): " . $datos['hora_inicio']);
        error_log("9. hora_fin (s): " . $datos['hora_fin']);
        error_log("10. duracion_minutos (i): " . $datos['duracion_minutos']);
        error_log("11. tipo_horario (s): " . $datos['tipo_horario']); // NUEVO
        error_log("12. gic (s): " . $datos['gic']);
        error_log("13. ib (s): " . $datos['ib']);
        error_log("14. subcategoria (s): " . $datos['subcategoria']);
        error_log("15. tipo_fabricacion (i): " . $datos['tipo_fabricacion']);
        error_log("16. categoria_fabricacion (s): " . $datos['categoria_fabricacion']);
        error_log("17. tipo_inspeccion (s): " . $datos['tipo_inspeccion']);
        error_log("====================================");
        
        // Vincular parámetros
        // FORMATO ACTUALIZADO: Ahora son 37 parámetros (agregamos tipo_horario)
        // Conteo:
        // 1-2:   ii        (inspector_id, soldador_id)
        // 3:     s         (soldador_autorizado)
        // 4-9:   ssssss    (proceso hasta hora_fin)
        // 10:    i         (duracion_minutos)
        // 11:    s         (tipo_horario) <- NUEVO
        // 12-14: sss       (gic, ib, subcategoria)
        // 15:    i         (tipo_fabricacion)
        // 16-27: ssssssssssss (categoria_fabricacion hasta discontinuidades) = 12 strings
        // 28-33: iiiiii    (cantidad hasta cantidad_concesion)
        // 34-35: ss        (aplica_folio_select, proveedor)
        // 36:    i         (orden_compra)
        // 37:    s         (ensamble)
        // Total: 37 parámetros
        
        $stmt->bind_param(
            "iis" .             // 3: inspector_id, soldador_id, soldador_autorizado  
            "ssssss" .          // 6: proceso hasta hora_fin
            "i" .               // 1: duracion_minutos
            "s" .               // 1: tipo_horario (NUEVO)
            "sss" .             // 3: gic, ib, subcategoria
            "i" .               // 1: tipo_fabricacion
            "ssssssssssss" .    // 12: categoria_fabricacion hasta discontinuidades
            "iiiiii" .          // 6: cantidad hasta cantidad_concesion
            "ss" .              // 2: aplica_folio_select, proveedor
            "i" .               // 1: orden_compra
            "s",                // 1: ensamble
            // Valores en el MISMO orden:
            $datos['inspector_id'],           // 1 - i
            $datos['soldador_id'],            // 2 - i
            $datos['soldador_autorizado'],    // 3 - s
            $datos['proceso'],                // 4 - s
            $datos['subproceso_nivel_1'],     // 5 - s
            $datos['subproceso_nivel_2'],     // 6 - s
            $datos['fecha'],                  // 7 - s
            $datos['hora_inicio'],            // 8 - s
            $datos['hora_fin'],               // 9 - s
            $datos['duracion_minutos'],       // 10 - i
            $datos['tipo_horario'],           // 11 - s (NUEVO)
            $datos['gic'],                    // 12 - s
            $datos['ib'],                     // 13 - s
            $datos['subcategoria'],           // 14 - s
            $datos['tipo_fabricacion'],       // 15 - i
            $datos['categoria_fabricacion'],  // 16 - s
            $datos['tipo_inspeccion'],        // 17 - s
            $datos['aplica_muestra_select'],  // 18 - s
            $datos['aplica_prueba_select'],   // 19 - s
            $datos['tipos_prueba'],           // 20 - s
            $datos['validando_plantilla'],    // 21 - s
            $datos['aplica_especial_select'], // 22 - s
            $datos['tipos_especial'],         // 23 - s
            $datos['aplica_soldadura_select'],// 24 - s
            $datos['numero_soldador'],        // 25 - s
            $datos['soldadura_cumple_select'],// 26 - s
            $datos['discontinuidades'],       // 27 - s
            $datos['cantidad'],               // 28 - i
            $datos['cantidad_liberado'],      // 29 - i
            $datos['cantidad_pnc'],           // 30 - i
            $datos['cantidad_retrabajo'],     // 31 - i
            $datos['cantidad_reproceso'],     // 32 - i
            $datos['cantidad_concesion'],     // 33 - i
            $datos['aplica_folio_select'],    // 34 - s
            $datos['proveedor'],              // 35 - s
            $datos['orden_compra'],           // 36 - i
            $datos['ensamble']                // 37 - s
        );
        
        if (!$stmt->execute()) {
            error_log("ERROR EN EXECUTE: " . $stmt->error);
            throw new Exception("Error al ejecutar inserción: " . $stmt->error);
        }
        
        error_log("INSERCIÓN EXITOSA. ID: " . $stmt->insert_id);
        error_log("TIPO DE HORARIO GUARDADO: " . $datos['tipo_horario']);
        
        return $stmt->insert_id;
    }
    
    /**
     * Inserta los folios asociados a una inspección
     */
    // DESPUÉS:
    private function insertarFolios($inspeccion_id, $folios) {
        $sql = "INSERT INTO inspecciones_folios (
            inspeccion_id,
            folio_area,
            folio_numero,
            folio_accion,
            folio_proceso_origen,
            folio_descripcion
        ) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conexion->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Error al preparar consulta de folios: " . $this->conexion->error);
        }
        
        foreach ($folios as $folio) {
                $stmt->bind_param(
                "isssss",
                $inspeccion_id,
                $folio['area'],
                $folio['numero'],
                $folio['accion'],
                $folio['proceso_origen'],
                $folio['descripcion']
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Error al insertar folio: " . $stmt->error);
            }
        }
        
        return true;
    }
    
    // ================================================================
    // MÉTODOS DE CONSULTA
    // ================================================================
    
    /**
     * Obtiene una inspección por ID
     */
    public function obtenerInspeccionPorId($id) {
        $sql = "SELECT * FROM inspecciones WHERE id = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
    /**
     * Obtiene los folios de una inspección
     */
    public function obtenerFoliosPorInspeccion($inspeccion_id) {
        $sql = "SELECT * FROM inspecciones_folios WHERE inspeccion_id = ? ORDER BY id ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $inspeccion_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $folios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $folios[] = $fila;
        }
        
        return $folios;
    }
    
    /**
     * Obtiene todas las inspecciones con paginación
     */
    public function obtenerTodasInspecciones($limite = 100, $offset = 0) {
        $sql = "SELECT 
                    i.*,
                    u.usuario as inspector_usuario,
                    u.alias as inspector_nombre,
                    s.numero_soldador,
                    CONCAT(s.nombre, ' ', s.apellido) as soldador_nombre,
                    (SELECT COUNT(*) FROM inspecciones_folios WHERE inspeccion_id = i.id) as total_folios
                FROM inspecciones i
                INNER JOIN usuarios u ON i.inspector_id = u.id
                LEFT JOIN soldadores s ON i.soldador_id = s.id
                ORDER BY i.fecha DESC, i.hora_inicio DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $limite, $offset);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $inspecciones = [];
        while ($fila = $resultado->fetch_assoc()) {
            $inspecciones[] = $fila;
        }
        
        return $inspecciones;
    }
    
    /**
     * Obtiene soldadores activos
     */
    public function obtenerSoldadoresActivos() {
        $sql = "SELECT 
                    id,
                    numero_soldador,
                    CONCAT(nombre, ' ', apellido) as nombre_completo,
                    empresa,
                    ensamble
                FROM soldadores 
                WHERE estatus = 'ACTIVO'
                ORDER BY ensamble ASC, numero_soldador ASC";
        
        $resultado = $this->conexion->query($sql);
        
        $soldadores = [];
        while ($fila = $resultado->fetch_assoc()) {
            $soldadores[] = $fila;
        }
        
        return $soldadores;
    }
}
?>