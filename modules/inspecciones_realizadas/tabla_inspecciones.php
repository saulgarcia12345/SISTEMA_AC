<div class="tabla-scrollable">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <!-- Información básica -->
                <th style="min-width: 60px;">ID</th>
                <th style="min-width: 100px;">Fecha</th>
                <th style="min-width: 100px;">Hora Inicio</th>
                <th style="min-width: 100px;">Hora Fin</th>
                <th style="min-width: 80px;">Duración<br>(min)</th>
                <th style="min-width: 100px;">Tipo<br>Horario</th>
                
                <!-- Personal -->
                <th style="min-width: 150px;">Inspector</th>
                <th style="min-width: 150px;">Soldador</th>
                <th style="min-width: 100px;">Núm.<br>Soldador</th>
                <th style="min-width: 100px;">Soldador<br>Autorizado</th>
                
                <!-- Proceso -->
                <th style="min-width: 120px;">Proceso</th>
                <th style="min-width: 120px;">Subproceso 1</th>
                <th style="min-width: 120px;">Subproceso 2</th>
                
                <!-- Códigos -->
                <th style="min-width: 80px;">GIC</th>
                <th style="min-width: 80px;">IB</th>
                
                <!-- Categorización -->
                <th style="min-width: 150px;">Subcategoría</th>
                <th style="min-width: 100px;">Tipo<br>Fabricación</th>
                <th style="min-width: 150px;">Categoría<br>Fabricación</th>
                <th style="min-width: 100px;">Tipo<br>Inspección</th>
                <th style="min-width: 100px;">Ensamble</th>
                
                <!-- Controles especiales -->
                <th style="min-width: 100px;">Aplica<br>Muestra</th>
                <th style="min-width: 100px;">Aplica<br>Prueba</th>
                <th style="min-width: 150px;">Tipos<br>Prueba</th>
                <th style="min-width: 100px;">Validando<br>Plantilla</th>
                <th style="min-width: 100px;">Aplica<br>Especial</th>
                <th style="min-width: 150px;">Tipos<br>Especial</th>
                
                <!-- Soldadura -->
                <th style="min-width: 100px;">Aplica<br>Soldadura</th>
                <th style="min-width: 100px;">Soldadura<br>Cumple</th>
                <th style="min-width: 150px;">Discontinuidades</th>
                
                <!-- Cantidades -->
                <th style="min-width: 80px;">Cantidad</th>
                <th style="min-width: 80px;">Liberado</th>
                <th style="min-width: 80px;">PNC</th>
                <th style="min-width: 80px;">Retrabajo</th>
                <th style="min-width: 80px;">Reproceso</th>
                <th style="min-width: 80px;">Concesión<br>(LBC)</th>
                
                <!-- Folios -->
                <th style="min-width: 100px;">Aplica<br>Folio</th>
                <th style="min-width: 80px;">Núm.<br>Folios</th>
                
                <!-- Maquila -->
                <th style="min-width: 150px;">Proveedor</th>
                <th style="min-width: 100px;">Orden<br>Compra</th>
                
                <!-- Auditoría -->
                <th style="min-width: 150px;">Fecha<br>Registro</th>
                <th style="min-width: 150px;">Última<br>Actualización</th>
                
                <!-- Acciones -->
                <th style="min-width: 120px; position: sticky; right: 0; background: #212529;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($inspecciones->num_rows > 0): ?>
                <?php while($row = $inspecciones->fetch_assoc()): ?>
                    <tr>
                        <!-- Información básica -->
                        <td><?= $row['id'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td>
                        <td><?= date('H:i', strtotime($row['hora_inicio'])) ?></td>
                        <td><?= date('H:i', strtotime($row['hora_fin'])) ?></td>
                        <td class="text-center"><?= $row['duracion_minutos'] ?></td>
                        <td>
                            <?php if ($row['tipo_horario'] === 'normal'): ?>
                                <span class="badge bg-success">Normal</span>
                            <?php elseif ($row['tipo_horario'] === 'extra'): ?>
                                <span class="badge bg-warning text-dark">Extra</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">N/A</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Personal -->
                        <td><?= htmlspecialchars($row['inspector_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['soldador_nombre'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($row['numero_soldador']) ?></td>
                        <td>
                            <?php if ($row['soldador_autorizado'] === 'si'): ?>
                                <span class="badge bg-success">Sí</span>
                            <?php elseif ($row['soldador_autorizado'] === 'no'): ?>
                                <span class="badge bg-danger">No</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">N/A</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Proceso -->
                        <td><?= htmlspecialchars($row['proceso']) ?></td>
                        <td><?= htmlspecialchars($row['subproceso_nivel_1']) ?></td>
                        <td><?= htmlspecialchars($row['subproceso_nivel_2']) ?></td>
                        
                        <!-- Códigos -->
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['gic']) ?></span></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['ib']) ?></span></td>
                        
                        <!-- Categorización -->
                        <td><?= htmlspecialchars($row['subcategoria']) ?></td>
                        <td class="text-center">
                            <?php if ($row['tipo_fabricacion'] > 0): ?>
                                <span class="badge bg-primary">Tipo <?= $row['tipo_fabricacion'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['categoria_fabricacion']) ?></td>
                        <td><?= htmlspecialchars($row['tipo_inspeccion']) ?></td>
                        <td><?= htmlspecialchars($row['ensamble']) ?></td>
                        
                        <!-- Controles especiales -->
                        <td><?= strtoupper($row['aplica_muestra_select']) ?></td>
                        <td><?= strtoupper($row['aplica_prueba_select']) ?></td>
                        <td><?= formatearJSON($row['tipos_prueba']) ?></td>
                        <td><?= htmlspecialchars($row['validando_plantilla']) ?></td>
                        <td><?= strtoupper($row['aplica_especial_select']) ?></td>
                        <td><?= formatearJSON($row['tipos_especial']) ?></td>
                        
                        <!-- Soldadura -->
                        <td><?= strtoupper($row['aplica_soldadura_select']) ?></td>
                        <td><?= strtoupper($row['soldadura_cumple_select']) ?></td>
                        <td><?= formatearJSON($row['discontinuidades']) ?></td>
                        
                        <!-- Cantidades -->
                        <td class="text-center fw-bold"><?= $row['cantidad'] ?></td>
                        <td class="text-center text-success fw-bold"><?= $row['cantidad_liberado'] ?></td>
                        <td class="text-center text-danger fw-bold"><?= $row['cantidad_pnc'] ?></td>
                        <td class="text-center text-warning fw-bold"><?= $row['cantidad_retrabajo'] ?></td>
                        <td class="text-center text-warning fw-bold"><?= $row['cantidad_reproceso'] ?></td>
                        <td class="text-center text-info fw-bold"><?= $row['cantidad_concesion'] ?></td>
                        
                        <!-- Folios -->
                        <td><?= strtoupper($row['aplica_folio_select']) ?></td>
                        <td class="text-center">
                            <?php if ($row['total_folios'] > 0): ?>
                                <span class="badge bg-warning text-dark"><?= $row['total_folios'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">0</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Maquila -->
                        <td><?= htmlspecialchars($row['proveedor']) ?></td>
                        <td class="text-center">
                            <?php if ($row['orden_compra'] > 0): ?>
                                <?= $row['orden_compra'] ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Auditoría -->
                        <td><?= date('d/m/Y H:i', strtotime($row['fecha_registro'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['fecha_actualizacion'])) ?></td>
                        
                        <!-- Acciones (sticky) -->
                        <td class="text-center" style="position: sticky; right: 0; background: white;">
                            <button class="btn btn-info btn-sm btn-ver" data-id="<?= $row['id'] ?>" title="Ver detalle">
                                👁️
                            </button>
                            <?php if ($_SESSION['rol'] === 'administrador'): ?>
                            <button class="btn btn-danger btn-sm btn-eliminar" data-id="<?= $row['id'] ?>" title="Eliminar">
                                🗑️
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="44" class="text-center text-muted py-4">
                        No se encontraron inspecciones con los filtros aplicados
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Función auxiliar para formatear JSON
function formatearJSON($json) {
    if (!$json || $json === 'null' || $json === 'N/A' || empty($json)) {
        return '<span class="text-muted">-</span>';
    }
    
    try {
        $data = is_string($json) ? json_decode($json, true) : $json;
        
        if (is_array($data) && count($data) > 0) {
            $items = array_map(function($item) {
                return '<span class="badge bg-light text-dark border me-1 mb-1">' . htmlspecialchars($item) . '</span>';
            }, $data);
            return implode('', $items);
        }
        
        return '<span class="text-muted">-</span>';
    } catch (Exception $e) {
        return '<span class="text-muted">-</span>';
    }
}
?>

<script>
    // Actualizar totales
    <?php if (isset($totales)): ?>
    document.getElementById('totalInspecciones').textContent = '<?= $totales['total_inspecciones'] ?? 0 ?>';
    document.getElementById('totalPiezas').textContent = '<?= $totales['total_piezas'] ?? 0 ?>';
    document.getElementById('totalLiberadas').textContent = '<?= $totales['total_liberadas'] ?? 0 ?>';
    document.getElementById('totalPnc').textContent = '<?= $totales['total_pnc'] ?? 0 ?>';
    document.getElementById('panelTotales').style.display = 'block';
    <?php endif; ?>
</script>