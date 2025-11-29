<?php
/**
 * MODELO DE SOLDADORES
 * Maneja todas las operaciones de base de datos relacionadas con soldadores
 */

class SoldadorModel {
    private $conexion;
    
    // Definición de todas las subcategorías por tipo de fabricación
    private $subcategorias_completas = [
        1 => ['Barandales', 'Vigas', 'Guardas', 'Tapa', 'Escaleras', 'Paso de gato', 'Plataformas', 'Charolas', 'Columnas', 'Clips', 'Yugos', 'Ángulos', 'Tee´s', 'Canales', 'Puertas abatibles'],
        2 => ['Track', 'Actuadores', 'Paros', 'Antibacks'],
        3 => ['Curvas verticales y horizontales', 'Volantes', 'Tensor', 'Tracks con cambio de drop (quick drop)', 'Juntas de Expansión', 'Cruces', 'Cambiavías', 'Tapa flat top', 'Cadena', 'Motrices', 'Transferencias', 'Transportador de rodillos', 'Posicionador', 'Gravity roll'],
        4 => ['Carrier pintura', 'Carrier cajas', 'Carrier chasis', 'Carrier cabina', 'Carrier de gancho', 'Carrier body side', 'Carrier de motor', 'Carrier de combo', 'Skid', 'Turn table', 'Silla ergonomica', 'Gancho de motores', 'Skillet', 'Elevador', 'VDL', 'Shuttle', 'Dosificador', 'Transportadores y Racks Gyptech', 'Dollys', 'Racks', 'Manipuladores', 'Piezas y/o Ensambles Maquinados', 'Otros dispositivos o elementos de transportador']
    ];

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * Listar todos los soldadores ordenados por apellido y nombre
     */
    public function listar() {
        $sql = "SELECT * FROM soldadores ORDER BY apellido, nombre ASC";
        return $this->conexion->query($sql);
    }

    /**
     * Obtener un soldador específico por ID
     */
    public function obtener($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM soldadores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $soldador = $result->fetch_assoc();
            
            // Procesar cada tipo de fabricación
            for ($i = 1; $i <= 4; $i++) {
                $campo = "fabricacion_$i";
                
                if (!empty($soldador[$campo]) && $soldador[$campo] !== null) {
                    $valor = trim($soldador[$campo]);
                    
                    // Si es "Completo", expandir a todas las subcategorías
                    if (strcasecmp($valor, 'Completo') === 0) {
                        $soldador[$campo] = implode(',', $this->subcategorias_completas[$i]);
                    } else {
                        // Normalizar los valores
                        $valores_array = array_map('trim', explode(',', $valor));
                        $soldador[$campo] = implode(',', $valores_array);
                    }
                } else {
                    $soldador[$campo] = '';
                }
            }
            
            return $soldador;
        }
        
        return null;
    }

    /**
     * Obtener soldadores activos para dropdowns
     */
    public function listarActivos() {
        $sql = "SELECT id, ensamble, nombre, apellido, numero_soldador, empresa 
                FROM soldadores 
                WHERE estatus = 'ACTIVO' 
                ORDER BY ensamble ASC, apellido ASC, nombre ASC";
        
        $result = $this->conexion->query($sql);
        $soldadores = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $soldadores[] = [
                    'id' => $row['id'],
                    'ensamble' => $row['ensamble'],
                    'nombre_completo' => $row['nombre'] . ' ' . $row['apellido'],
                    'numero_soldador' => $row['numero_soldador'],
                    'empresa' => $row['empresa']
                ];
            }
        }
        
        return $soldadores;
    }

    /**
     * Verificar si un número de soldador ya existe
     */
    public function existeNumeroSoldador($numero_soldador, $excluir_id = null) {
        if ($excluir_id) {
            $stmt = $this->conexion->prepare("SELECT id FROM soldadores WHERE numero_soldador = ? AND id != ?");
            $stmt->bind_param("si", $numero_soldador, $excluir_id);
        } else {
            $stmt = $this->conexion->prepare("SELECT id FROM soldadores WHERE numero_soldador = ?");
            $stmt->bind_param("s", $numero_soldador);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    /**
     * Procesar subcategorías
     * Si todas están seleccionadas, guarda "Completo"
     * Si no, guarda la lista separada por comas
     */
    private function procesarSubcategorias($tipo, $subcategorias_seleccionadas) {
        if (!is_array($subcategorias_seleccionadas) || count($subcategorias_seleccionadas) === 0) {
            return NULL;
        }
        
        // Verificar si todas las subcategorías están seleccionadas
        $todas_completas = count($subcategorias_seleccionadas) === count($this->subcategorias_completas[$tipo]);
        
        if ($todas_completas) {
            // Verificar que realmente sean todas las correctas
            $diff = array_diff($this->subcategorias_completas[$tipo], $subcategorias_seleccionadas);
            if (empty($diff)) {
                return 'Completo';
            }
        }
        
        // Si no están todas, guardar la lista
        return implode(',', $subcategorias_seleccionadas);
    }

    /**
     * Crear un nuevo soldador
     */
    public function crear($data) {
        // Validar número de soldador único
        if ($this->existeNumeroSoldador($data['numero_soldador'])) {
            return ['exito' => false, 'mensaje' => "El número de soldador '{$data['numero_soldador']}' ya está registrado"];
        }

        // Procesar tipos de fabricación
        $tipos_fabricacion_string = !empty($data['tipos_fabricacion']) ? implode(',', $data['tipos_fabricacion']) : '';
        
        // Inicializar todas las fabricaciones como NULL
        $fabricacion_1 = NULL;
        $fabricacion_2 = NULL;
        $fabricacion_3 = NULL;
        $fabricacion_4 = NULL;

        // Procesar SOLO los tipos que están marcados
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $tipo = trim($tipo);
            $campo_nombre = "fabricacion_$tipo";
            
            if (isset($data[$campo_nombre]) && is_array($data[$campo_nombre]) && count($data[$campo_nombre]) > 0) {
                $$campo_nombre = $this->procesarSubcategorias($tipo, $data[$campo_nombre]);
            }
        }

        // Validación: verificar que cada tipo marcado tenga al menos una subcategoría
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $tipo = trim($tipo);
            $var_name = "fabricacion_$tipo";
            if (empty($$var_name)) {
                return ['exito' => false, 'mensaje' => "Debe seleccionar al menos una subcategoría para el Tipo $tipo"];
            }
        }

        // Preparar la consulta de inserción
        $sql = "INSERT INTO soldadores (
                    ensamble, nombre, apellido, empresa, numero_soldador, 
                    tipos_fabricacion, fabricacion_1, fabricacion_2, fabricacion_3, fabricacion_4, 
                    procesos_soldadura, certificado, estatus
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "sssssssssssss",
            $data['ensamble'],
            $data['nombre'],
            $data['apellido'],
            $data['empresa'],
            $data['numero_soldador'],
            $tipos_fabricacion_string,
            $fabricacion_1,
            $fabricacion_2,
            $fabricacion_3,
            $fabricacion_4,
            $data['procesos_soldadura'],
            $data['certificado'],
            $data['estatus']
        );
        
        $exito = $stmt->execute();
        return [
            'exito' => $exito,
            'mensaje' => $exito ? '✅ Soldador registrado exitosamente' : '❌ Error al registrar soldador: ' . $stmt->error
        ];
    }

    /**
     * Actualizar un soldador existente
     */
    public function actualizar($id, $data) {
        // Validar número de soldador único (excepto el actual)
        if ($this->existeNumeroSoldador($data['numero_soldador'], $id)) {
            return ['exito' => false, 'mensaje' => "El número de soldador '{$data['numero_soldador']}' ya está registrado en otro soldador"];
        }

        // Procesar tipos de fabricación
        $tipos_fabricacion_string = !empty($data['tipos_fabricacion']) ? implode(',', $data['tipos_fabricacion']) : '';
        
        // INICIALIZAR TODAS LAS FABRICACIONES COMO NULL
        $fabricacion_1 = NULL;
        $fabricacion_2 = NULL;
        $fabricacion_3 = NULL;
        $fabricacion_4 = NULL;
        
        // Procesar SOLO los tipos que están marcados
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $tipo = trim($tipo);
            $campo_nombre = "fabricacion_$tipo";
            
            if (isset($data[$campo_nombre]) && is_array($data[$campo_nombre]) && count($data[$campo_nombre]) > 0) {
                $$campo_nombre = $this->procesarSubcategorias($tipo, $data[$campo_nombre]);
            }
        }
        
        // Validación: verificar que cada tipo marcado tenga al menos una subcategoría
        $errores = [];
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $tipo = trim($tipo);
            $var_name = "fabricacion_$tipo";
            if (empty($$var_name)) {
                $errores[] = "Tipo $tipo";
            }
        }
        
        if (!empty($errores)) {
            return ['exito' => false, 'mensaje' => '❌ Debe seleccionar al menos una subcategoría para: ' . implode(', ', $errores)];
        }
        
        // Preparar la consulta de actualización
        $sql = "UPDATE soldadores SET
                    ensamble = ?, nombre = ?, apellido = ?, empresa = ?, numero_soldador = ?,
                    tipos_fabricacion = ?, fabricacion_1 = ?, fabricacion_2 = ?, fabricacion_3 = ?, fabricacion_4 = ?,
                    procesos_soldadura = ?, certificado = ?, estatus = ?
                WHERE id = ?";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "sssssssssssssi",
            $data['ensamble'],
            $data['nombre'],
            $data['apellido'],
            $data['empresa'],
            $data['numero_soldador'],
            $tipos_fabricacion_string,
            $fabricacion_1,
            $fabricacion_2,
            $fabricacion_3,
            $fabricacion_4,
            $data['procesos_soldadura'],
            $data['certificado'],
            $data['estatus'],
            $id
        );
        
        $exito = $stmt->execute();
        return [
            'exito' => $exito,
            'mensaje' => $exito ? '✅ Soldador actualizado exitosamente' : '❌ Error al actualizar soldador: ' . $stmt->error
        ];
    }

    /**
     * Eliminar un soldador
     */
    public function eliminar($id) {
        // Verificar que el soldador existe
        $stmt = $this->conexion->prepare("SELECT nombre, apellido FROM soldadores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return ['exito' => false, 'mensaje' => '❌ Soldador no encontrado'];
        }
        
        $soldador = $result->fetch_assoc();
        $nombre_completo = $soldador['nombre'] . ' ' . $soldador['apellido'];
        $stmt->close();
        
        // Eliminar soldador
        $stmt = $this->conexion->prepare("DELETE FROM soldadores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $exito = $stmt->execute();
        
        return [
            'exito' => $exito,
            'mensaje' => $exito ? "✅ Soldador '$nombre_completo' eliminado exitosamente" : '❌ Error al eliminar soldador: ' . $stmt->error
        ];
    }
}