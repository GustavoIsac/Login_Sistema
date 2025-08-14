<?php
$servidor = "localhost";
$usuario  = "root"; // Padrão do XAMPP
$senha    = "";
$banco    = "cad_site";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
