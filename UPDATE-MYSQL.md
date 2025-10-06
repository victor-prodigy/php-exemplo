```php
<?php
include 'conexao.php';

$id = 1;
$novo_email = "novoemail@example.com";
$novo_status = "inativo";

$sql = "UPDATE usuarios SET email='$novo_email', status='$novo_status' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
  echo "Usuário atualizado com sucesso!";
} else {
  echo "Erro ao atualizar: " . $conn->error;
}

$conn->close();
?>
```
