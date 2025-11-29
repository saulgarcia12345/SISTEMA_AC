<style>

.footer-modern {
    background: linear-gradient(135deg, #1a1d29 0%, #0f1419 100%);
    padding: 0.5rem 1rem;
    text-align: center;
    border-top: 1px solid rgba(32, 201, 151, 0.3);
    box-shadow: 0 -1px 4px rgba(0, 0, 0, 0.1);
    margin-top: auto;
}

.footer-modern .footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
}

.footer-modern .company-name {
    color: white;
    font-weight: 600;
    font-size: 0.68rem;
    letter-spacing: 0.2px;
    line-height: 1.2;
}

.footer-modern .system-name {
    color: rgba(32, 201, 151, 0.9);
    font-size: 0.65rem;
    font-weight: 500;
    line-height: 1.2;
}

.footer-modern .copyright {
    color: rgba(255, 255, 255, 0.4);
    font-size: 0.6rem;
    line-height: 1.2;
}

.footer-modern .footer-divider {
    width: 35px;
    height: 1px;
    background: linear-gradient(90deg, transparent, #20c997, transparent);
    margin: 0.15rem auto;
}


.footer-modern:hover .system-name {
    color: #20c997;
    transition: color 0.3s ease;
}


@media (max-width: 768px) {
    .footer-modern {
        padding: 0.4rem 0.8rem;
    }
    
    .footer-modern .company-name {
        font-size: 0.65rem;
    }
    
    .footer-modern .system-name {
        font-size: 0.6rem;
    }
    
    .footer-modern .copyright {
        font-size: 0.55rem;
    }
}
</style>

<footer class="footer-modern">
    <div class="footer-content">
        <div class="company-name">
            © <?= date('Y'); ?> Grupo de Ingeniería Capricornio S.A. de C.V.
        </div>
        <div class="footer-divider"></div>
        <div class="system-name">
            Sistema de Aseguramiento de la Calidad
        </div>
        <div class="copyright">
            Todos los derechos reservados
        </div>
    </div>
</footer>