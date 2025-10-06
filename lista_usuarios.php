<?php
header('Content-Type: application/json; charset=utf-8');

// Configuração do banco
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "exemplo_db";

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  echo json_encode(["erro" => "Erro na conexão com o banco"]);
  exit;
}

// Buscar todos os usuários
$sql = "SELECT id, nome, email, ativo, criado_em FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

$usuarios = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
  }
}

echo json_encode($usuarios, JSON_UNESCAPED_UNICODE);
$conn->close();
