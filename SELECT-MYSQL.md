```php
<?php
include 'conexao.php';

$sql = "SELECT id, nome, email, status FROM usuarios";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row["id"] . " - Nome: " . $row["nome"] . 
         " - Email: " . $row["email"] . 
         " - Status: " . $row["status"] . "<br>";
  }
} else {
  echo "Nenhum resultado encontrado.";
}

$conn->close();
?>
```
