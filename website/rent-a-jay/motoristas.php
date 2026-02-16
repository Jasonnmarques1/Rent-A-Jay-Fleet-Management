<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$mensagem = "";
$edit_mode = false;
$id_editar = "";
$nome = ""; $nif = ""; $contacto = ""; $status = "ativo";

if (($_SERVER["REQUEST_METHOD"] == "POST" || isset($_GET['delete'])) && !$is_admin) {
    die("Acesso Negado: Visitantes não podem alterar dados.");
}

if (isset($_GET['delete']) && $is_admin) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM drivers WHERE id=$id");
    header("Location: motoristas.php");
    exit();
}

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_editar = $_GET['edit'];
    $result = $conn->query("SELECT * FROM drivers WHERE id=$id_editar");
    if ($row = $result->fetch_assoc()) {
        $nome = $row['nome'];
        $nif = $row['nif'];
        $contacto = $row['contacto'];
        $status = $row['status'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $is_admin) {
    $nome_post = $_POST['nome'];
    $nif_post = $_POST['nif'];
    $contacto_post = $_POST['contacto'];
    $status_post = $_POST['status'];
    $id_post = $_POST['id'];

    if (!empty($id_post)) {
        $sql = "UPDATE drivers SET nome=?, nif=?, contacto=?, status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome_post, $nif_post, $contacto_post, $status_post, $id_post);
        $msg_sucesso = "Motorista atualizado!";
    } else {
        $sql = "INSERT INTO drivers (nome, nif, contacto, status) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nome_post, $nif_post, $contacto_post, $status_post);
        $msg_sucesso = "Motorista criado!";
    }

    if ($stmt->execute()) {
        $mensagem = "<div class='card' style='background:rgba(0,255,157,0.1); border-color:var(--neon-green); color:var(--neon-green); padding:10px; margin-bottom:20px;'>$msg_sucesso</div>";
        $nome = ""; $nif = ""; $contacto = ""; $edit_mode = false;
    } else {
        $mensagem = "<div class='card' style='background:rgba(255,0,85,0.1); border-color:var(--neon-red); color:var(--neon-red); padding:10px; margin-bottom:20px;'>Erro: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>RENT-A-JAY | Motoristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h1><i class="fas fa-users-cog"></i> Gestão de Equipa</h1>
    
    <?php if(!$is_admin): ?>
        <div class="card" style="border:1px solid #f39c12; color:#f39c12; margin-bottom:20px;">
            <i class="fas fa-lock"></i> <b>Modo Visitante:</b> Você tem permissão apenas para visualizar.
        </div>
    <?php endif; ?>

    <?php echo $mensagem; ?>

    <div class="card-grid" style="grid-template-columns: <?php echo $is_admin ? '1fr 2fr' : '1fr'; ?>;">
        
        <?php if($is_admin): ?>
        <div class="card">
            <h3><i class="fas fa-user-plus"></i> <?php echo $edit_mode ? "Editar Perfil" : "Novo Motorista"; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $id_editar; ?>">
                <label style="font-size:12px; color:#94a3b8;">Nome Completo</label>
                <input type="text" name="nome" value="<?php echo $nome; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">NIF</label>
                <input type="text" name="nif" value="<?php echo $nif; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Contacto</label>
                <input type="text" name="contacto" value="<?php echo $contacto; ?>" required style="margin-bottom:15px;">
                <label style="font-size:12px; color:#94a3b8;">Estado</label>
                <select name="status" style="margin-bottom:20px;">
                    <option value="ativo" <?php if($status=='ativo') echo 'selected'; ?>>🟢 Ativo</option>
                    <option value="inativo" <?php if($status=='inativo') echo 'selected'; ?>>🔴 Inativo</option>
                </select>
                <button type="submit" class="btn btn-save" style="width:100%;"><i class="fas fa-save"></i> <?php echo $edit_mode ? "Atualizar" : "Registar"; ?></button>
                <?php if($edit_mode): ?>
                    <a href="motoristas.php" class="btn" style="display:block; text-align:center; margin-top:10px; background:#475569; color:white; text-decoration:none;">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-list-ul"></i> Base de Dados</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome / NIF</th>
                        <th>Contacto</th>
                        <th>Status</th>
                        <?php if($is_admin): ?> <th>Ações</th> <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM drivers ORDER BY id DESC");
                while ($row = $result->fetch_assoc()) {
                    $status_color = ($row['status'] == 'ativo') ? 'var(--neon-green)' : 'var(--neon-red)';
                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td><b>{$row['nome']}</b><br><small style='color:#64748b'>{$row['nif']}</small></td>
                            <td>{$row['contacto']}</td>
                            <td><span style='color:$status_color; font-weight:bold; border:1px solid $status_color; padding:2px 8px; border-radius:4px; font-size:10px;'>".strtoupper($row['status'])."</span></td>";
                    
                    if($is_admin) {
                        echo "<td>
                                <a href='motoristas.php?edit={$row['id']}' class='btn-edit'><i class='fas fa-pen'></i></a>
                                <a href='motoristas.php?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Remover?\")'><i class='fas fa-trash'></i></a>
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