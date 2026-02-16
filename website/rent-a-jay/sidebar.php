<div class="sidebar">
    <div class="logo-area">
        <div class="logo-icon"><i class=""></i></div>
        <div class="logo-text">RENT-A-JAY</div>
    </div>
    
    <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="fas fa-home"></i> <span>Visão Geral</span>
    </a>
    <a href="tendencias.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tendencias.php' ? 'active' : ''; ?>">
        <i class="fas fa-chart-line"></i> <span>Tech Trends</span>
    </a>
    <a href="motoristas.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'motoristas.php' ? 'active' : ''; ?>">
        <i class="fas fa-user-astronaut"></i> <span>Motoristas</span>
    </a>
    <a href="carros.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'carros.php' ? 'active' : ''; ?>">
        <i class="fas fa-car"></i> <span>Frota</span>
    </a>
    <a href="mapa.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'mapa.php' ? 'active' : ''; ?>">
        <i class="fas fa-map-marked-alt"></i> <span>Rastreio 3D</span>
    </a>

    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="admin_users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : ''; ?>" style="border: 1px solid rgba(0, 255, 157, 0.1); color: var(--neon-green); margin-top:10px;">
            <i class="fas fa-user-shield"></i> <span>Gestão Acessos</span>
        </a>
    <?php endif; ?>
    
    <div style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px;">
        <a href="logout.php" style="color: var(--neon-red);">
            <i class="fas fa-power-off"></i> 
            <span>Sair (<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>)</span>
        </a>
    </div>
</div>