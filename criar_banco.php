<?php

$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
  die("Erro na conexao: ". $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS exemplo_db";
if ($conn->query($sql) === TRUE) {
  echo "Banco de dados 'exemplo_db' criado com sucesso!<br>";
} else {
  echo "Erro ao criar banco: " . $conn->error . "<br>";
}

$conn->close();