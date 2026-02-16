<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Acesso</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: black;
            overflow: hidden;
        }
        /* Efeito de background animado */
        .bg-animation {
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, transparent 20%, #000 120%), url('https://assets.codepen.io/1462889/pat.png');
            opacity: 0.2;
            animation: move 100s linear infinite;
        }
        @keyframes move { from { transform: translate(0,0); } to { transform: translate(-100px, -100px); } }
        
        .login-card {
            width: 350px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            z-index: 10;
            box-shadow: 0 0 50px rgba(0, 243, 255, 0.1);
            text-align: center;
            transition: transform 0.1s;
        }
        input { width: 90%; margin-bottom: 20px; background: rgba(0,0,0,0.5); color: white; border: 1px solid #333; }
        button { width: 100%; padding: 15px; background: var(--neon-blue); border:none; border-radius:5px; font-weight:bold; cursor:pointer; }
        button:hover { box-shadow: 0 0 20px var(--neon-blue); }
    </style>
</head>
<body>

<div class="bg-animation"></div>

<div class="login-card" id="card3d">
    <h2 style="color:var(--neon-blue); margin-top:0;">SYSTEM ACCESS</h2>
    <p style="color:gray; font-size:12px; letter-spacing:2px;">RENT-A-JAY SECURITY</p>
    <br>
    <form action="login_process.php" method="POST">
        <input type="text" name="username" placeholder="ID de Operador" required>
        <input type="password" name="password" placeholder="Chave de Acesso" required>
        <button type="submit">INICIAR SISTEMA</button>
    </form>
</div>

<script>
    // Efeito 3D de inclinação no Login
    const card = document.getElementById('card3d');
    document.addEventListener('mousemove', (e) => {
        let xAxis = (window.innerWidth / 2 - e.pageX) / 25;
        let yAxis = (window.innerHeight / 2 - e.pageY) / 25;
        card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
    });
</script>

</body>
</html>