<?php
session_start();
require 'conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($usuario = $result->fetch_assoc()) {
    if (password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];

        $stmt->close();
        $conn->close();

        header("Location: ../dashboard.php");
        exit;
    } else {
        $stmt->close();
        $conn->close();

        header("Location: ../login.html?erro=senha");
        exit;
    }
} else {
    $stmt->close();
    $conn->close();

    header("Location: ../login.html?erro=usuario");
    exit;
}
