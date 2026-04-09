<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="sgc-sidebar">
    <div class="sgc-brand">
        SGC
        <span>Sistema de Gestión</span>
    </div>

    <a href="index.php" class="sgc-nav-link <?= $current === 'index.php' ? 'active' : '' ?>">
        <span class="sgc-nav-icon">👥</span> Colaboradores
    </a>
    <a href="aguinaldo.php" class="sgc-nav-link <?= $current === 'aguinaldo.php' ? 'active' : '' ?>">
        <span class="sgc-nav-icon">💰</span> Aguinaldo
    </a>
    <a href="vacaciones.php" class="sgc-nav-link <?= $current === 'vacaciones.php' ? 'active' : '' ?>">
        <span class="sgc-nav-icon">🏖️</span> Vacaciones
    </a>
</aside>