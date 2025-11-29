<?php
/**
 * TABLA DE SOLDADORES
 * Vista de tabla que se carga dinámicamente
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que existe la variable $soldadores
if (!isset($soldadores)) {
    echo '<div class="alert alert-danger">Error: No se pudieron cargar los datos</div>';
    exit;
}
?>

<div class="tabla-scrollable">
    <?php if ($soldadores && $soldadores->num_rows > 0): ?>
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>Ensamble</th>
                    <th>Nombre</th>
                    <th>Empresa</th>
                    <th>Número</th>
                    <th>Tipos Fab.</th>
                    <th>Fabricación</th>
                    <th>Procesos</th>
                    <th>Certificado</th>
                    <th>Estatus</th>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador'): ?>
                    <th>Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $soldadores->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['ensamble']) ?></td>
                        <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
                        <td><?= htmlspecialchars($row['empresa']) ?></td>
                        <td><strong><?= htmlspecialchars($row['numero_soldador']) ?></strong></td>
                        <td><?= htmlspecialchars($row['tipos_fabricacion']) ?></td>
                        <td style="font-size: 0.85em;">
                            <?php
                            $fabricacion_detalle = [];
                            for ($i = 1; $i <= 4; $i++) {
                                if (!empty($row["fabricacion_$i"])) {
                                    $fabricacion_detalle[] = "$i: " . htmlspecialchars($row["fabricacion_$i"]);
                                }
                            }
                            echo implode('<br>', $fabricacion_detalle);
                            ?>
                        </td>
                        <td style="font-size: 0.85em;"><?= htmlspecialchars($row['procesos_soldadura']) ?></td>
                        <td>
                            <span class="badge <?= $row['certificado'] === 'CERTIFICADO' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= htmlspecialchars($row['certificado']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= $row['estatus'] === 'ACTIVO' ? 'bg-success' : 'bg-danger' ?>">
                                <?= htmlspecialchars($row['estatus']) ?>
                            </span>
                        </td>

                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador'): ?>
                        <td>
                            <button class="btn btn-warning btn-sm btn-editar me-1" data-id="<?= $row['id'] ?>">✏️</button>
                            <button class="btn btn-danger btn-sm btn-eliminar" data-id="<?= $row['id'] ?>">🗑️</button>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No hay soldadores registrados</div>
    <?php endif; ?>
</div>