<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rol = $_SESSION['rol'] ?? '';
$modActivo = $_GET['mod'] ?? 'inicio';


$modulosSidebar = [];

if ($rol === 'administrador') {
    $modulosSidebar = [
        'inicio' => ['icon' => '🏠', 'label' => 'Inicio'],
        'gestionar_usuarios' => ['icon' => '👥', 'label' => 'Gestionar Usuarios'],
        'registrar_inspecciones' => ['icon' => '✏️', 'label' => 'Registrar Inspecciones'],
        'inspecciones_realizadas' => ['icon' => '🔍', 'label' => 'Inspecciones Realizadas'],
        'gestionar_soldadores' => ['icon' => '👨‍🏭', 'label' => 'Soldadores'],
        'evaluacion' => ['icon' => '📈', 'label' => 'Evaluación'],
        'producto_no_conforme' => ['icon' => '❌', 'label' => 'Producto No Conforme'],
        'indicadores' => ['icon' => '📊', 'label' => 'Indicadores']
    ];
} elseif ($rol === 'inspector') {
    $modulosSidebar = [
        'inicio' => ['icon' => '🏠', 'label' => 'Inicio'],
        'registrar_inspecciones' => ['icon' => '✏️', 'label' => 'Registrar Inspecciones'],
        'inspecciones_realizadas' => ['icon' => '🔍', 'label' => 'Inspecciones Realizadas'],
        'gestionar_soldadores' => ['icon' => '👨‍🏭', 'label' => 'Soldadores'],
        'evaluacion' => ['icon' => '📈', 'label' => 'Evaluación'],
        'producto_no_conforme' => ['icon' => '❌', 'label' => 'Producto No Conforme'],
        'indicadores' => ['icon' => '📊', 'label' => 'Indicadores']
    ];
}
?>

<style>


#sidebar {
    width: 250px;
    min-width: 250px;
    max-width: 250px;
    min-height: 100vh;
    background: linear-gradient(180deg, #1a1d29 0%, #0f1419 100%);
    padding: 1rem 0;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    position: sticky;
    top: 0;
    transition: all 0.3s ease;
    overflow-y: auto;
    overflow-x: hidden;
    box-sizing: border-box;
}

#sidebar * {
    box-sizing: border-box;
}


.sidebar-logo {
    text-align: center;
    padding: 0 0.5rem;
    margin-bottom: 1rem;
    width: 100%;
}

.sidebar-logo img {
    max-height: 50px;
    max-width: 100%;
    height: auto;
    filter: brightness(1.1);
    transition: transform 0.3s ease;
}

.sidebar-logo:hover img {
    transform: scale(1.05);
}


#toggleSidebar {
    background: linear-gradient(135deg, #0d6efd, #20c997);
    border: none;
    color: white;
    padding: 0.5rem;
    margin: 0 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    width: auto;
    max-width: calc(100% - 1rem);
}

#toggleSidebar i {
    font-size: 1rem;
}

#toggleSidebar:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(13, 110, 253, 0.4);
}

#toggleSidebar:active {
    transform: translateY(0);
}


.sidebar-role {
    background: rgba(255, 255, 255, 0.05);
    padding: 0.6rem 0.5rem;
    margin: 0 0.5rem 1rem;
    border-radius: 8px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.1);
    max-width: calc(100% - 1rem);
}

.sidebar-role i {
    color: #20c997;
    font-size: 1rem;
    display: block;
    margin-bottom: 0.3rem;
}

.role-text {
    color: white;
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}

.sidebar-nav {
    flex: 1;
    padding: 0 0.5rem;
    width: 100%;
}

#sidebar .nav-link {
    color: rgba(255, 255, 255, 0.7);
    padding: 0.55rem 0.5rem;
    margin-bottom: 0.4rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    transition: all 0.3s ease;
    font-size: 0.72rem;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    width: 100%;
    max-width: 100%;
}

#sidebar .nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 4px;
    background: linear-gradient(135deg, #0d6efd, #20c997);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

#sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.08);
    color: white;
    transform: translateX(5px);
}

#sidebar .nav-link:hover::before {
    transform: scaleY(1);
}

#sidebar .nav-link.active {
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.2), rgba(32, 201, 151, 0.2));
    color: white;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
}

#sidebar .nav-link.active::before {
    transform: scaleY(1);
}

.nav-icon {
    font-size: 0.9rem;
    flex-shrink: 0;
    width: 18px;
    text-align: center;
}

.nav-label {
    flex: 1;
    line-height: 1.25;
    word-wrap: break-word;
    overflow-wrap: break-word;
    hyphens: auto;
    max-width: 100%;
}


.sidebar-footer {
    padding: 0.8rem 0.5rem;
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: 0.8rem;
    width: 100%;
}

.sidebar-footer small {
    color: rgba(255, 255, 255, 0.4);
    font-size: 0.65rem;
}


#sidebar::-webkit-scrollbar {
    width: 6px;
}

#sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

#sidebar::-webkit-scrollbar-thumb {
    background: rgba(32, 201, 151, 0.3);
    border-radius: 10px;
}

#sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(32, 201, 151, 0.5);
}


#sidebar.sidebar-collapsed {
    width: 80px;
    min-width: 80px;
}

#sidebar.sidebar-collapsed .nav-label,
#sidebar.sidebar-collapsed .role-text,
#sidebar.sidebar-collapsed .sidebar-footer {
    display: none;
}

#sidebar.sidebar-collapsed .sidebar-logo img {
    max-height: 35px;
}

#sidebar.sidebar-collapsed #toggleSidebar {
    padding: 0.5rem;
    margin: 0 0.5rem 1rem;
}


@media (max-width: 768px) {
    #sidebar {
        position: fixed;
        z-index: 999;
        left: -250px;
        top: 0;
        height: 100vh;
    }

    #sidebar.active {
        left: 0;
    }
    
    .nav-label {
        font-size: 0.82rem;
    }
}
</style>

<div id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <img src="/SISTEMA_AC/assets/img/logocapri.png" alt="Logo Empresa" class="img-fluid">
    </div>

    <!-- Botón para colapsar -->
    <button id="toggleSidebar" class="btn btn-sm w-100">
        <i class="bi bi-list"></i>
    </button>

    <!-- Título dinámico con ícono -->
    <div class="sidebar-role">
        <i class="bi bi-person-badge"></i>
        <span class="role-text"><?= strtoupper($rol) ?></span>
    </div>

    <!-- Menú -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <?php foreach ($modulosSidebar as $modulo => $info):
                $active = ($modulo === $modActivo) ? 'active' : '';
            ?>
            <li class="nav-item">
                <a class="nav-link <?= $active ?>" href="dashboard.php?mod=<?= $modulo ?>">
                    <span class="nav-icon"><?= $info['icon'] ?></span>
                    <span class="nav-label"><?= $info['label'] ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Footer del sidebar -->
    <div class="sidebar-footer">
        <small>Sistema v1.0</small>
    </div>
</div>