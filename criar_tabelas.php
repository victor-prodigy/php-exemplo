<?php
// Configuração do banco
$servername = "localhost";
$username   = "root";  // ajuste se necessário
$password   = "";      // ajuste se necessário
$dbname     = "exemplo_db"; // banco já criado antes

// Conectar ao banco
$conn = new mysqli($servername, $username, $password, $dbname);

// Checar conexão
if ($conn->connect_error) {
  die("Erro na conexão: " . $conn->connect_error);
}

// SQL para criar a tabela de usuários
$sqlUsuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    ativo ENUM('ativo', 'inativo') DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlUsuarios) === TRUE) {
  echo "Tabela 'usuarios' criada com sucesso!<br>";
} else {
  echo "Erro ao criar tabela usuarios: " . $conn->error . "<br>";
}

// Exemplo de outra tabela (opcional): logins
$sqlLogins = "CREATE TABLE IF NOT EXISTS logins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    ultimo_login TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
)";

if ($conn->query($sqlLogins) === TRUE) {
  echo "Tabela 'logins' criada com sucesso!<br>";
} else {
  echo "Erro ao criar tabela logins: " . $conn->error . "<br>";
}

$conn->close();
