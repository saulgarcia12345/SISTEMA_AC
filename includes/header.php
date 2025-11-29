<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rolTexto = '';
switch($_SESSION['rol'] ?? '') {
    case 'administrador':
        $rolTexto = 'Administrador';
        $perfilLink = 'dashboard.php?mod=perfil';
        break;
    case 'inspector':
        $rolTexto = 'Inspector';
        $perfilLink = 'dashboard.php?mod=perfil';
        break;
    default:
        $rolTexto = 'Usuario';
        $perfilLink = 'dashboard.php?mod=perfil';
}
?>

<header class="header-premium d-flex justify-content-between align-items-center flex-wrap p-3 mb-4">
    <div>
        <h5 class="mb-1 fw-bold text-white">Bienvenid@, <?= htmlspecialchars($_SESSION['usuario'] ?? 'Invitado'); ?></h5>
        <small class="text-light-opacity">Rol: <?= htmlspecialchars($rolTexto); ?></small>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="<?= $perfilLink; ?>" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 header-btn">
            <i class="bi bi-person-circle"></i> Perfil
        </a>

        <a href="auth/logout.php" 
        class="btn btn-danger btn-sm d-flex align-items-center gap-1 header-btn"
        onclick="return confirm('¿Estás seguro de que deseas cerrar sesión?');">
            <i class="bi bi-box-arrow-right"></i> Salir
        </a>

    </div>
</header>

<style>

.header-premium {
    background: linear-gradient(135deg, #0d6efd, #20c997);
    border-radius: 0px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.header-premium:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    transform: translateY(-2px);
}


.header-btn {
    transition: all 0.3s ease;
}

.header-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}


.text-light-opacity {
    color: rgba(255,255,255,0.8);
    font-size: 0.85rem;
}
</style>
