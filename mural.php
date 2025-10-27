<?php
// Configurações do banco de dados
$host = "127.0.0.1";
$usuario = "root"; // altere se necessário
$senha = "";        // coloque sua senha, se houver
$banco = "joaquim1d";

// Conexão com o banco
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Inserir nova mensagem
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $conn->real_escape_string($_POST["nome"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $mensagem = $conn->real_escape_string($_POST["mensagem"]);

    if (!empty($nome) && !empty($email) && !empty($mensagem)) {
        $sql = "INSERT INTO tabela (nome, email, mensagem) VALUES ('$nome', '$email', '$mensagem')";
        $conn->query($sql);
    }
}

// Buscar mensagens
$resultado = $conn->query("SELECT * FROM tabela ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mural de Mensagens</title>
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background-color: #0a0a0a;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            background-image: radial-gradient(circle at top left, #1a1a1a, #000);
            min-height: 100vh;
        }

        h1 {
            text-align: center;
            padding: 30px 0 10px 0;
            color: #00bfff;
            text-shadow: 0 0 10px #00bfff;
        }

        form {
            background-color: #111;
            color: #ddd;
            padding: 25px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            margin: 0 auto 40px auto;
            box-shadow: 0 0 15px rgba(0, 191, 255, 0.2);
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: none;
            border-radius: 5px;
            background-color: #222;
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 8px #00bfff;
        }

        button {
            margin-top: 15px;
            background-color: #00bfff;
            color: #000;
            font-weight: bold;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }

        button:hover {
            background-color: #0099cc;
            box-shadow: 0 0 12px #00bfff;
        }

        h2 {
            text-align: center;
            color: #00bfff;
            text-shadow: 0 0 5px #00bfff;
            margin-bottom: 20px;
        }

        .mensagem {
            background-color: #111;
            border-left: 5px solid #00bfff;
            padding: 15px 20px;
            margin: 15px auto;
            border-radius: 8px;
            max-width: 700px;
            box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
            transition: 0.3s;
        }

        .mensagem:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(0, 191, 255, 0.3);
        }

        .mensagem strong {
            color: #00bfff;
        }

        .mensagem small {
            color: #888;
        }

        .mensagem p {
            margin-top: 8px;
            line-height: 1.4;
            color: #ccc;
        }

        footer {
            text-align: center;
            color: #555;
            margin-top: 40px;
            font-size: 0.9em;
            padding-bottom: 20px;
        }

        /* Scrollbar personalizada (opcional) */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00bfff;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #111;
        }
    </style>
</head>
<body>

<h1>Mural de Mensagens 💬</h1>

<form method="POST" action="">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Mensagem:</label>
    <textarea name="mensagem" rows="4" required></textarea>

    <button type="submit">Enviar Mensagem</button>
</form>

<h2>Mensagens Recentes</h2>

<?php
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        echo "<div class='mensagem'>";
        echo "<strong>" . htmlspecialchars($row['nome']) . "</strong> ";
        echo "<small>(" . htmlspecialchars($row['email']) . ")</small>";
        echo "<p>" . nl2br(htmlspecialchars($row['mensagem'])) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; color:#888;'>Nenhuma mensagem ainda.</p>";
}
$conn->close();
?>

<footer>© <?php echo date("Y"); ?> - Mural de Mensagens</footer>

</body>
</html>
