<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rol = $_SESSION['rol'] ?? '';

// Definir módulos según el rol
$modulos = [];

if ($rol === 'administrador') {
    $modulos = [
        'gestionar_usuarios' => ['icon' => '👥', 'label' => 'Gestionar Usuarios'],
        'registrar_inspecciones' => ['icon' => '✏️', 'label' => 'Registrar Inspecciones'],
        'inspecciones_realizadas' => ['icon' => '🔍', 'label' => 'Inspecciones Realizadas'],
        'gestionar_soldadores' => ['icon' => '👨‍🏭', 'label' => 'Soldadores'],
        'evaluacion' => ['icon' => '📈', 'label' => 'Evaluación'],
        'producto_no_conforme' => ['icon' => '❌', 'label' => 'Producto No Conforme'],
        'indicadores' => ['icon' => '📊', 'label' => 'Indicadores'],
    ];
} elseif ($rol === 'inspector') {
    $modulos = [
        'registrar_inspecciones' => ['icon' => '✏️', 'label' => 'Registrar Inspecciones'],
        'inspecciones_realizadas' => ['icon' => '🔍', 'label' => 'Inspecciones Realizadas'],
        'gestionar_soldadores' => ['icon' => '👨‍🏭', 'label' => 'Soldadores'],
        'evaluacion' => ['icon' => '📈', 'label' => 'Evaluación'],
        'producto_no_conforme' => ['icon' => '❌', 'label' => 'Producto No Conforme'],
        'indicadores' => ['icon' => '📊', 'label' => 'Indicadores'],
    ];
}
?>

<div class="container">
    <h2 class="mb-4">¡Hola, Bienvenido!</h2>
    <p class="lead">Selecciona una sección para acceder a los módulos del sistema.</p>

    <div class="row mt-4">
        <?php foreach ($modulos as $modulo => $info): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <a href="dashboard.php?mod=<?= $modulo ?>" class="text-decoration-none">
                    <div class="card text-center shadow-sm h-100 module-card">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <div class="fs-1 mb-2"><?= $info['icon'] ?></div>
                            <h5 class="card-title"><?= $info['label'] ?></h5>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Estilos para mantener consistencia con sidebar y dashboard -->
<style>
.module-card {
    border-radius: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: linear-gradient(145deg, #1a1d29, #0f1419);
    color: #fff;
    cursor: pointer;
}

.module-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(32, 201, 151, 0.4);
}

.module-card .card-title {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.95rem;
}

.module-card .fs-1 {
    font-size: 3rem;
}

@media (max-width: 768px) {
    .module-card .fs-1 {
        font-size: 2.5rem;
    }
}
</style>
