# 📘 Guia de Manipulação de Banco de Dados em PHP (MySQLi)

Este documento serve como referência rápida para realizar operações básicas de **CRUD** (Create, Read, Update, Delete) em PHP usando MySQLi.

---

## 🧱 1. Conexão com o Banco de Dados

```php
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "meu_banco";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Erro na conexão: " . $conn->connect_error);
}
echo "Conexão bem-sucedida!";
?>
```
