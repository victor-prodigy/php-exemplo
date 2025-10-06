```php
<?php
include 'conexao.php';

$nome = "João Silva";
$email = "joao@example.com";
$status = "ativo";

$sql = "INSERT INTO usuarios (nome, email, status) VALUES ('$nome', '$email', '$status')";

if ($conn->query($sql) === TRUE) {
  echo "Novo usuário inserido com sucesso!";
} else {
  echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
```

✅ Dica: sempre valide os dados antes de inserir.
💡 Use prepare() e bind_param() para evitar SQL Injection.