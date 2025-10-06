<?php
// Configuração do banco
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exemplo_db";

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Erro na conexão: " . $conn->connect_error);
}

// Receber dados
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$ativo = $_POST['ativo'] ?? 'ativo';

// Inserir no banco
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, ativo) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $ativo);

if ($stmt->execute()) {
  echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>
            <h2>Usuário cadastrado com sucesso!</h2>
            <p>Status do usuário: <strong style='color:" . ($ativo == 'ativo' ? 'green' : 'red') . "'>" . ucfirst($ativo) . "</strong></p>
            <a href='formulario.html'>Voltar</a>
          </div>";
} else {
  echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();
