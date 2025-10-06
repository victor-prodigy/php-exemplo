```php
<?php
include 'conexao.php';

$id = 3;

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql) === TRUE) {
  echo "Usuário removido com sucesso!";
} else {
  echo "Erro ao deletar: " . $conn->error;
}

$conn->close();
?>
```
