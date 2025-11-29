<div class="tabla-scrollable">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Empresa</th>
                <th>Usuario</th>
                <th>Alias</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Creado en</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $usuarios->fetch_assoc()): ?>
                <tr class="<?= $row['activo'] == 0 ? 'table-secondary' : '' ?>">
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['empresa']) ?></td>
                    <td><?= htmlspecialchars($row['usuario']) ?></td>
                    <td><?= htmlspecialchars($row['alias']) ?></td>
                    <td><?= ucfirst($row['rol']) ?></td>
                    <td>
                        <?php if($row['activo'] == 1): ?>
                            <span class="badge bg-success">✅ Activo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">⛔ Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['creado_en'] ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm btn-editar" data-id="<?= $row['id'] ?>" title="Editar">
                            ✏️
                        </button>
                        
                        <?php if($row['activo'] == 1): ?>
                            <button class="btn btn-secondary btn-sm btn-desactivar" data-id="<?= $row['id'] ?>" title="Desactivar">
                                ⛔
                            </button>
                        <?php else: ?>
                            <button class="btn btn-success btn-sm btn-activar" data-id="<?= $row['id'] ?>" title="Activar">
                                ✅
                            </button>
                        <?php endif; ?>
                        
                        <button class="btn btn-danger btn-sm btn-eliminar" data-id="<?= $row['id'] ?>" title="Eliminar permanentemente">
                            🗑️
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>