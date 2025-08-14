<?php
require 'conexao.php';

// Recebe dados do formulário
$nome        = $_POST['nome_completo'] ?? '';
$email       = $_POST['email'] ?? '';
$senha       = $_POST['senha'] ?? '';
$conf_senha  = $_POST['confirmar_senha'] ?? '';
$cpf         = $_POST['cpf'] ?? '';
$nascimento  = $_POST['data_nascimento'] ?? null;
$telefone    = $_POST['telefone'] ?? '';
$endereco    = $_POST['endereco'] ?? '';
$cidade      = $_POST['cidade'] ?? '';
$estado      = $_POST['estado'] ?? '';
$cep         = $_POST['cep'] ?? '';
$sexo        = $_POST['sexo'] ?? '';
$observacoes = $_POST['observacoes'] ?? '';

// 1. Verifica senhas
if ($senha !== $conf_senha) {
    die("As senhas não coincidem!");
}

// 2. Verifica se o e-mail já existe
$sqlCheck = "SELECT id FROM usuarios WHERE email = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("s", $email);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows > 0) {
    $stmtCheck->close();
    $conn->close();
    die("Este e-mail já está cadastrado. Tente outro.");
}
$stmtCheck->close();

// 3. Criptografa a senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// 4. Insere no banco (corrigindo a ordem dos parâmetros)
$sql = "INSERT INTO usuarios 
(nome_completo, email, senha, data_nascimento, cpf, telefone, endereco, cidade, estado, cep, sexo, observacoes) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

$stmt->bind_param(
    "ssssssssssss",
    $nome,
    $email,
    $senhaHash,
    $nascimento,
    $cpf,
    $telefone,
    $endereco,
    $cidade,
    $estado,
    $cep,
    $sexo,
    $observacoes
);

if ($stmt->execute()) {
    header("Location: ../login.html?cadastro=sucesso");
    exit;
} else {
    echo "Erro ao registrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
