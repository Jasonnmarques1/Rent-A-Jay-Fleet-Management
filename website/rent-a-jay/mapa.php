<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENT-A-JAY | Rastreio 3D</title>
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* CSS ESPECÍFICO DO MAPA */
        html, body { height: 100%; margin: 0; overflow: hidden; background: #000; box-sizing: border-box; }
        *, *:before, *:after { box-sizing: inherit; }

        .content {
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 80px; /* Largura da sidebar fechada */
            padding: 0;
            z-index: 1;
            transition: left 0.4s ease;
        }

        #map-container {
            width: 100%; height: 100%;
            position: relative;
            background-color: #000;
            transition: transform 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
        }

        #map { width: 100%; height: 100%; background: #000; }

        /* TRUQUE: Filtro para deixar o mapa escuro/neon */
        .leaflet-layer, .leaflet-control-zoom-in, .leaflet-control-zoom-out, .leaflet-control-attribution {
            filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
        }
        
        /* Classe para inclinar o mapa (3D) */
        .mode-3d {
            transform: perspective(1000px) rotateX(50deg) scale(1.1) translateY(-50px);
        }

        /* HUD RESPONSIVO */
        .hud-wrapper {
            position: absolute; top: 20px; right: 20px; z-index: 9999;
            display: flex; flex-direction: column; align-items: flex-end;
            max-width: 90%;
        }

        .hud-trigger-icon {
            width: 45px; height: 45px;
            background: rgba(0, 243, 255, 0.1);
            border: 2px solid var(--neon-blue);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--neon-blue);
            cursor: pointer;
            box-shadow: 0 0 15px var(--neon-blue);
            animation: pulse 2s infinite;
        }

        .hud-wrapper:hover .hud-trigger-icon {
            background: var(--neon-blue); color: black; animation: none;
        }

        .hud-panel {
            margin-top: 15px; width: 300px; max-width: 85vw;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid var(--neon-blue);
            border-radius: 10px; padding: 20px;
            color: white; font-family: 'Orbitron', sans-serif;
            box-shadow: 0 10px 40px rgba(0,0,0,0.8);
            opacity: 0; visibility: hidden;
            transform: translateY(-10px);
            transition: 0.3s ease;
        }

        .hud-wrapper:hover .hud-panel {
            opacity: 1; visibility: visible; transform: translateY(0);
        }

        .hud-stat {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 8px; font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 4px;
        }

        .btn-3d-toggle {
            position: absolute; bottom: 40px; left: 50%;
            transform: translateX(-50%); z-index: 9999;
            background: var(--neon-blue); color: black;
            padding: 12px 30px; border: none; border-radius: 30px;
            font-weight: bold; cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.4);
            transition: 0.3s;
        }
        .btn-3d-toggle:hover { transform: translateX(-50%) scale(1.05); background: white; }

        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(0, 243, 255, 0.4); } 70% { box-shadow: 0 0 0 15px rgba(0, 243, 255, 0); } 100% { box-shadow: 0 0 0 0 rgba(0, 243, 255, 0); } }

        /* Ícones Customizados */
        .custom-div-icon { background: transparent; border: none; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    
    <div class="hud-wrapper">
        <div class="hud-trigger-icon"><i class="fas fa-radar"></i></div>
        <div class="hud-panel">
            <h3 style="margin:0 0 15px 0; color:var(--neon-blue); border-bottom:1px solid var(--neon-blue); padding-bottom:5px; font-size:16px;">
                <i class="fas fa-satellite-dish"></i> SAT LINK
            </h3>
            <div class="hud-stat"><span>Estado:</span> <span style="color:var(--neon-green)">ONLINE</span></div>
            <div class="hud-stat"><span>Sinal GPS:</span> <span>FORTE</span></div>
            <div class="hud-stat"><span>Frota Ativa:</span> <span id="count-cars" style="color:var(--neon-blue)">0</span></div>
            <div id="live-coords" style="text-align:right; font-size:10px; color:#aaa; margin-top:10px;">A aguardar dados...</div>
        </div>
    </div>

    <div id="map-container">
        <div id="map"></div>
    </div>

    <button class="btn-3d-toggle" onclick="toggle3D()">
        <i class="fas fa-cube"></i> MODO TÁTICO 3D
    </button>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // 1. Mapa Base (OpenStreetMap)
    var map = L.map('map', { zoomControl: false }).setView([38.7223, -9.1393], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
        maxZoom: 19
    }).addTo(map);

    var marcadores = L.layerGroup().addTo(map);

    // 2. Função de Atualização
    function atualizarPosicoes() {
        fetch('api_gps.php')
            .then(response => response.json())
            .then(carros => {
                marcadores.clearLayers();
                
                // Atualizar HUD
                const countEl = document.getElementById('count-cars');
                if(countEl) countEl.innerText = carros.length;

                if(carros.length > 0) {
                    const coordsEl = document.getElementById('live-coords');
                    if(coordsEl) {
                        coordsEl.innerHTML = `LAT: <span style="color:white">${parseFloat(carros[0].latitude).toFixed(4)}</span><br>LON: <span style="color:white">${parseFloat(carros[0].longitude).toFixed(4)}</span>`;
                    }
                }

                // Desenhar Carros
                carros.forEach(carro => {
                    let color = '#00ff9d'; // Verde
                    if(carro.disponibilidade === 'em_uso') color = '#f39c12'; // Laranja
                    if(carro.disponibilidade === 'manutencao') color = '#ff0055'; // Vermelho

                    var customIcon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="font-size:24px; color:${color}; text-shadow:0 0 10px ${color}; transform:rotate(-45deg);">
                                <i class="fas fa-location-arrow"></i>
                               </div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });

                    L.marker([carro.latitude, carro.longitude], {icon: customIcon})
                        .addTo(marcadores)
                        .bindPopup(`<b>${carro.matricula}</b><br>${carro.modelo}`);
                });
            })
            .catch(err => console.error("Erro GPS:", err));
    }

    // 3. Função 3D
    function toggle3D() {
        const container = document.getElementById('map-container');
        const btn = document.querySelector('.btn-3d-toggle');
        container.classList.toggle('mode-3d');
        setTimeout(() => { map.invalidateSize(); }, 300);
        
        if (container.classList.contains('mode-3d')) {
            btn.innerHTML = 'MODO 2D';
            btn.style.background = '#ff0055';
            map.setZoom(14);
        } else {
            btn.innerHTML = 'MODO TÁTICO 3D';
            btn.style.background = '#00f3ff';
            map.setZoom(13);
        }
    }

    // Inicialização
    setTimeout(() => { map.invalidateSize(); }, 500);
    setInterval(atualizarPosicoes, 3000);
    atualizarPosicoes();
</script>

</body>
</html>