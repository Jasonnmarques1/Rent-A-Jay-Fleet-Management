<?php
session_start();
include 'db.php';

// SEGURANÇA MÁXIMA
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password']; 
    $role = $_POST['role'];

    $check = $conn->query("SELECT id FROM users WHERE username='$user'");
    if($check->num_rows > 0) {
        $mensagem = "<div class='card' style='color:var(--neon-red); border-color:var(--neon-red);'>Utilizador já existe!</div>";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $user, $pass, $role);
        
        if ($stmt->execute()) {
            $mensagem = "<div class='card' style='color:var(--neon-green); border-color:var(--neon-green);'>Utilizador criado!</div>";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
    }
    header("Location: admin_users.php");
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Utilizadores</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h1><i class="fas fa-user-shield"></i> Gestão de Acessos</h1>
    <?php echo $mensagem; ?>

    <div class="card-grid" style="grid-template-columns: 1fr 2fr;">
        <div class="card">
            <h3>Novo Acesso</h3>
            <form method="POST">
                <label style="font-size:12px; color:#94a3b8;">Username</label>
                <input type="text" name="username" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Senha</label>
                <input type="text" name="password" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Permissão</label>
                <select name="role" style="margin-bottom:20px;">
                    <option value="visitor">Visitante (Turista)</option>
                    <option value="admin">Administrador Total</option>
                </select>
                <button type="submit" class="btn btn-save" style="width:100%;">Criar Utilizador</button>
            </form>
        </div>

        <div class="card">
            <h3>Utilizadores do Sistema</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Permissão</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users");
                while ($row = $result->fetch_assoc()) {
                    $cor = ($row['role'] == 'admin') ? 'var(--neon-red)' : 'var(--neon-blue)';
                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td>{$row['username']}</td>
                            <td><span style='color:$cor; border:1px solid $cor; padding:2px 5px; border-radius:4px;'>".strtoupper($row['role'])."</span></td>
                            <td>";
                    if($row['id'] != $_SESSION['user_id']) {
                        echo "<a href='admin_users.php?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Apagar?\")'><i class='fas fa-trash'></i></a>";
                    } else { echo "<small>(Você)</small>"; }
                    echo "</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>