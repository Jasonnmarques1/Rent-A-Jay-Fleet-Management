<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Procura o utilizador
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        // Verifica a senha (aceita texto simples OU hash para facilitar o desenvolvimento)
        if ($pass === $row['password'] || password_verify($pass, $row['password'])) {
            
            // Login Sucesso: Cria a sessão
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Senha incorreta!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Utilizador não encontrado!'); window.location='index.php';</script>";
    }
}
?>