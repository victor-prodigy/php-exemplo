<?php
include 'conexao.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $sql = "DELETE FROM usuarios WHERE id = $id";

  if ($conn->query($sql) === TRUE) {
    echo "Usuário excluído com sucesso!";
  } else {
    echo "Erro ao excluir usuário: " . $conn->error;
  }
} else {
  echo "ID inválido.";
}

$conn->close();
