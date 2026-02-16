<?php
session_start();
include 'db.php';
// Verificar login
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Tech Trends</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h1><i class="fas fa-microchip"></i> Inteligência de Dados & Tendências</h1>
    
    <div class="card-grid">
        <div class="card">
            <h3>Eficiência Energética (EVs)</h3>
            <canvas id="energyChart"></canvas>
            <p style="text-align:center; font-size:12px; color:#00ff9d; margin-top:10px;">
                <i class="fas fa-arrow-up"></i> 15% Melhoria este mês
            </p>
        </div>
        <div class="card">
            <h3>Segurança (AI Score)</h3>
            <canvas id="safetyChart"></canvas>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h3><i class="fas fa-globe-americas"></i> Expansão Global Prevista</h3>
        <div style="height: 200px; display:flex; align-items:center; justify-content:center; background: radial-gradient(circle, rgba(0,243,255,0.1) 0%, transparent 70%); border-radius:10px;">
            <div style="text-align:center;">
                <i class="fas fa-network-wired fa-4x" style="color:var(--neon-blue); animation: float 3s infinite;"></i>
                <h2 style="margin:0; margin-top:10px; color:white;">98.4%</h2>
                <small style="color:#94a3b8;">Conectividade da Frota</small>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}
</style>

<script>
    // Gráfico de Linha (Energia)
    new Chart(document.getElementById('energyChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Consumo kW/h',
                data: [65, 59, 80, 81, 56, 55],
                borderColor: '#00f3ff',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(0, 243, 255, 0.1)'
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { display: false } } }
    });

    // Gráfico de Radar (Segurança IA)
    new Chart(document.getElementById('safetyChart'), {
        type: 'radar',
        data: {
            labels: ['Velocidade', 'Frenagem', 'Curvas', 'Descanso', 'Eco-Drive'],
            datasets: [{
                label: 'Média da Frota',
                data: [90, 85, 70, 80, 95],
                backgroundColor: 'rgba(255, 0, 85, 0.2)',
                borderColor: '#ff0055',
                pointBackgroundColor: '#ff0055'
            }]
        },
        options: { scales: { r: { grid: { color: 'rgba(255,255,255,0.1)' }, pointLabels: { color: 'white' } } } }
    });
</script>

</body>
</html>