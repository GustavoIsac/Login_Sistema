<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require 'php/conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Central de Agendamentos</title>
  <link rel="stylesheet" href="css/dashboard.css" />
</head>
<body>
  <header>
    <nav>
      <ul class="menu">
        <li><a href="dashboard.php" class="active">Dashboard</a></li>
        <li><a href="empresas_gerenciar.php">Minhas Empresas</a></li>
        <li><a href="agendamentos.php">Agendamentos</a></li>
        <li><a href="configuracoes.php">Configurações</a></li>
        <li>
          <form action="php/logout.php" method="POST" style="display:inline;">
            <button type="submit" class="btn-sair">Sair</button>
          </form>
        </li>
      </ul>
    </nav>
  </header>

  
</body>
</html>