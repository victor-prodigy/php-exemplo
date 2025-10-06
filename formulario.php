<?php

// conexao com banco
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exemplo_db";

// criar conexao
$conn = new mysqli($servername, $username, $password, $dbname);

// checar conexao
if ($conn->connect_error) {
  die("Erro na conexao: " . $conn->connect_error);
}

// receber dados do formulario
$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";

// evitar sql injection
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
  echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>
    <h2>Cadastro realizado com sucesso!</h2>
    <a href='formulario.html'>Voltar</a>
  </div>
  ";
} else {
  echo "Erro: " . $stmt->error;
}


$stmt->close();
$conn->close();
