<?php
// Dados de conexão com o banco de dados
$host = "127.0.0.1";    // Servidor (localhost)
$usuario = "root";      // Usuário do MySQL (padrão no XAMPP/WAMP)
$senha = "";            // Senha (geralmente vazia no XAMPP)
$banco = "joaquim1d";   // Nome do banco de dados

// Cria a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Define o charset para evitar problemas com acentuação
$conn->set_charset("utf8mb4");
?>
