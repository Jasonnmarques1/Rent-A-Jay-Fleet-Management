<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

// KPIs SQL
$total_carros = $conn->query("SELECT COUNT(*) FROM vehicles")->fetch_row()[0];
$carros_disp = $conn->query("SELECT COUNT(*) FROM vehicles WHERE disponibilidade='disponivel'")->fetch_row()[0];
$carros_uso = $conn->query("SELECT COUNT(*) FROM vehicles WHERE disponibilidade='em_uso'")->fetch_row()[0];
$carros_manut = $conn->query("SELECT COUNT(*) FROM vehicles WHERE disponibilidade='manutencao'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1><i class="fas fa-satellite-dish"></i> Painel de Controlo</h1>
        <div style="text-align:right;">
            <small style="color:gray;">Utilizador: <?php echo $_SESSION['username']; ?></small><br>
            <b style="color:var(--neon-green);">SISTEMA ONLINE</b>
        </div>
    </div>

    <div class="card-grid">
        <div class="card" style="border-bottom: 3px solid var(--neon-blue);">
            <i class="fas fa-car fa-2x" style="color:var(--neon-blue); float:right; opacity:0.5;"></i>
            <h3><?php echo $total_carros; ?></h3>
            <p>Total Veículos</p>
        </div>
        <div class="card" style="border-bottom: 3px solid var(--neon-green);">
            <i class="fas fa-check-circle fa-2x" style="color:var(--neon-green); float:right; opacity:0.5;"></i>
            <h3><?php echo $carros_disp; ?></h3>
            <p>Disponíveis</p>
        </div>
        <div class="card" style="border-bottom: 3px solid #f39c12;">
            <i class="fas fa-road fa-2x" style="color:#f39c12; float:right; opacity:0.5;"></i>
            <h3><?php echo $carros_uso; ?></h3>
            <p>Em Missão</p>
        </div>
        <div class="card" style="border-bottom: 3px solid var(--neon-red);">
            <i class="fas fa-tools fa-2x" style="color:var(--neon-red); float:right; opacity:0.5;"></i>
            <h3><?php echo $carros_manut; ?></h3>
            <p>Oficina</p>
        </div>
    </div>

    <div class="card-grid" style="grid-template-columns: 2fr 1fr;">
        <div class="card">
            <h3><i class="fas fa-chart-pie"></i> Estado da Frota</h3>
            <canvas id="frotaChart" style="max-height: 300px;"></canvas>
        </div>
        <div class="card">
            <h3><i class="fas fa-bolt"></i> Ações Rápidas</h3>
            <div style="display:flex; flex-direction:column; gap:10px; margin-top:20px;">
                <a href="carros.php" class="btn btn-neon">Adicionar Veículo</a>
                <a href="motoristas.php" class="btn btn-neon">Gerir Equipa</a>
                <a href="mapa.php" class="btn btn-neon">Abrir Mapa Tático</a>
                <a href="relatorio.php" target="_blank" class="btn btn-neon" style="border-color:var(--neon-green); color:var(--neon-green);">
    <i class="fas fa-file-pdf"></i> RELATÓRIO PDF
</a>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('frotaChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Disponível', 'Em Uso', 'Manutenção'],
            datasets: [{
                data: [<?php echo "$carros_disp, $carros_uso, $carros_manut"; ?>],
                backgroundColor: ['#00ff9d', '#f39c12', '#ff0055'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { color: 'white' } } }
        }
    });
</script>

</body>
</html>