<?php
session_start();
include 'db.php';

// 1. Verificar login
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

// 2. Verificar se é Admin
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$mensagem = "";
$edit_mode = false;
$id_editar = "";
$matricula = ""; $marca = ""; $modelo = ""; $ano = ""; $disponibilidade = "disponivel";

// SEGURANÇA BACKEND
if (($_SERVER["REQUEST_METHOD"] == "POST" || isset($_GET['delete'])) && !$is_admin) {
    die("<h2 style='color:red; text-align:center; margin-top:50px;'>ACESSO NEGADO: Visitantes não podem alterar a frota.</h2>");
}

// LÓGICA DE APAGAR (Só Admin)
if (isset($_GET['delete']) && $is_admin) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM vehicles WHERE id=$id");
    header("Location: carros.php");
    exit();
}

// LÓGICA DE CARREGAR DADOS
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_editar = $_GET['edit'];
    $result = $conn->query("SELECT * FROM vehicles WHERE id=$id_editar");
    if ($row = $result->fetch_assoc()) {
        $matricula = $row['matricula'];
        $marca = $row['marca'];
        $modelo = $row['modelo'];
        $ano = $row['ano'];
        $disponibilidade = $row['disponibilidade'];
    }
}

// LÓGICA DE SALVAR (Só Admin)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $is_admin) {
    $matricula_post = $_POST['matricula'];
    $marca_post = $_POST['marca'];
    $modelo_post = $_POST['modelo'];
    $ano_post = $_POST['ano'];
    $disp_post = $_POST['disponibilidade'];
    $id_post = $_POST['id'];

    if (!empty($id_post)) {
        $sql = "UPDATE vehicles SET matricula=?, marca=?, modelo=?, ano=?, disponibilidade=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssisi", $matricula_post, $marca_post, $modelo_post, $ano_post, $disp_post, $id_post);
        $msg_sucesso = "Veículo atualizado!";
    } else {
        $sql = "INSERT INTO vehicles (matricula, marca, modelo, ano, disponibilidade) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssis", $matricula_post, $marca_post, $modelo_post, $ano_post, $disp_post);
        $msg_sucesso = "Veículo registado!";
    }

    if ($stmt->execute()) {
        $mensagem = "<div class='card' style='background:rgba(0,243,255,0.1); border-color:var(--neon-blue); color:var(--neon-blue); padding:10px; margin-bottom:20px;'>$msg_sucesso</div>";
        $matricula = ""; $marca = ""; $modelo = ""; $ano = ""; $edit_mode = false;
    } else {
        $mensagem = "<div class='card' style='background:rgba(255,0,85,0.1); border-color:var(--neon-red); color:var(--neon-red); padding:10px; margin-bottom:20px;'>Erro: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Frota</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h1><i class="fas fa-space-shuttle"></i> Hangar da Frota</h1>
    
    <?php if(!$is_admin): ?>
        <div class="card" style="border:1px solid #f39c12; color:#f39c12; margin-bottom:20px;">
            <i class="fas fa-lock"></i> <b>Modo Visitante:</b> Você tem permissão apenas para ver a frota.
        </div>
    <?php endif; ?>

    <?php echo $mensagem; ?>

    <div class="card-grid" style="grid-template-columns: <?php echo $is_admin ? '1fr 2fr' : '1fr'; ?>;">
        
        <?php if($is_admin): ?>
        <div class="card">
            <h3><i class="fas fa-plus-circle"></i> <?php echo $edit_mode ? "Editar Veículo" : "Novo Veículo"; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $id_editar; ?>">

                <label style="font-size:12px; color:#94a3b8;">Matrícula</label>
                <input type="text" name="matricula" placeholder="AA-00-BB" value="<?php echo $matricula; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Marca</label>
                <input type="text" name="marca" value="<?php echo $marca; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Modelo</label>
                <input type="text" name="modelo" value="<?php echo $modelo; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Ano</label>
                <input type="number" name="ano" value="<?php echo $ano; ?>" required style="margin-bottom:15px;">
                
                <label style="font-size:12px; color:#94a3b8;">Estado Atual</label>
                <select name="disponibilidade" style="margin-bottom:20px;">
                    <option value="disponivel" <?php if($disponibilidade=='disponivel') echo 'selected'; ?>>🟢 Disponível</option>
                    <option value="em_uso" <?php if($disponibilidade=='em_uso') echo 'selected'; ?>>🚀 Em Missão</option>
                    <option value="manutencao" <?php if($disponibilidade=='manutencao') echo 'selected'; ?>>🔧 Oficina</option>
                </select>

                <button type="submit" class="btn btn-save" style="width:100%; background:var(--neon-blue); color:#0f172a;">
                    <i class="fas fa-save"></i> <?php echo $edit_mode ? "Atualizar Dados" : "Adicionar à Frota"; ?>
                </button>
                <?php if($edit_mode): ?>
                    <a href="carros.php" class="btn" style="display:block; text-align:center; margin-top:10px; background:#475569; color:white; text-decoration:none;">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-clipboard-list"></i> Inventário</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Veículo</th>
                        <th>Ano</th>
                        <th>Status</th>
                        <?php if($is_admin): ?> <th>Controlo</th> <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM vehicles ORDER BY id DESC");
                while ($row = $result->fetch_assoc()) {
                    $status_icon = ""; $status_color = "";
                    switch($row['disponibilidade']) {
                        case 'disponivel': $status_icon="🟢"; $status_color="var(--neon-green)"; break;
                        case 'em_uso': $status_icon="🚀"; $status_color="#f39c12"; break;
                        case 'manutencao': $status_icon="🔧"; $status_color="var(--neon-red)"; break;
                    }
                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td><b style='color:white; font-size:16px;'>{$row['matricula']}</b><br><small style='color:#94a3b8'>{$row['marca']} {$row['modelo']}</small></td>
                            <td>{$row['ano']}</td>
                            <td><span style='color:$status_color; border:1px solid $status_color; padding:4px 8px; border-radius:4px; font-size:11px; font-weight:bold;'>$status_icon " . strtoupper($row['disponibilidade']) . "</span></td>";
                    
                    if($is_admin) {
                        echo "<td>
                                <a href='carros.php?edit={$row['id']}' class='btn-edit'><i class='fas fa-pen'></i></a>
                                <a href='carros.php?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Desmantelar este veículo?\")'><i class='fas fa-trash'></i></a>
                              </td>";
                    }
                    echo "</tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>