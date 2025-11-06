<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobremesas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>


<?php
// 1. Criar conexão MySQL com mysqli
$servername = "localhost";
$username = "root";
$password = "Senai@118";
$dbname = "teste_formulario";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2. Criar tabela "Sobremesas"
$sql = "CREATE TABLE IF NOT EXISTS Sobremesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255),
    sabor VARCHAR(255),
    tipo VARCHAR(100),
    preco DECIMAL(10,2)
)";
$conn->query($sql);

// 3. Formulário para nome, sabor, tipo e preço
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo '
    <form method="POST">
        Nome da sobremesa: <input type="text" name="nome"><br>
        Sabor: <input type="text" name="sabor"><br>
        Tipo (ex: bolo, sorvete, pudim): <input type="text" name="tipo"><br>
        Preço (R$): <input type="number" step="0.01" name="preco"><br>
        <input type="submit" value="Cadastrar Sobremesa">
    </form>
    ';
}

// 4. Receber dados via POST e  Inserir dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $sabor = $_POST["sabor"];
    $tipo = $_POST["tipo"];
    $preco = $_POST["preco"];

    if ($nome == "" || $sabor == "" || $tipo == "" || $preco == "" || $preco <= 0) {
        echo "Preencha os campos corretamente.<br>";
    } else {
        $sqlInsert = "INSERT INTO Sobremesas (nome, sabor, tipo, preco) VALUES ('$nome', '$sabor', '$tipo', $preco)";
        if ($conn->query($sqlInsert) === TRUE) {
            echo "Sobremesa cadastrada com sucesso!<br>";

            // 5. Mostrar último registro inserido
            $ultimo_id = $conn->insert_id;
            $sqlSelect = "SELECT * FROM Sobremesas WHERE id = $ultimo_id";
            $resultado = $conn->query($sqlSelect);
            $sobremesa = $resultado->fetch_assoc();
            echo "ID: ".$sobremesa['id']." Nome: ".$sobremesa['nome']." Sabor: ".$sobremesa['sabor']." Tipo: ".$sobremesa['tipo']." Preço: R$ ".$sobremesa['preco']."<br>";
        } else {
            echo "Erro ao inserir: " . $conn->error . "<br>";
        }
    }
}

// 6. Listar todas as sobremesas em tabela 
echo "<h3>Sobremesas cadastradas</h3>";
$sqlAll = "SELECT * FROM Sobremesas";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Nome</th><th>Sabor</th><th>Tipo</th><th>Preço (R$)</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nome"]."</td>
                <td>".$row["sabor"]."</td>
                <td>".$row["tipo"]."</td>
                <td>".$row["preco"]."</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhuma sobremesa cadastrada.<br>";
}

echo "<h3>Sobremesas ordenadas por preço</h3>";
$sqlOrder = "SELECT * FROM Sobremesas ORDER BY preco";
$resOrder = $conn->query($sqlOrder);
if ($resOrder->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Nome</th><th>Sabor</th><th>Tipo</th><th>Preço (R$)</th></tr>";
    while ($row = $resOrder->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nome"]."</td>
                <td>".$row["sabor"]."</td>
                <td>".$row["tipo"]."</td>
                <td>".$row["preco"]."</td>
            </tr>";
    }
    echo "</table>";
}

// 7. Contar sobremesas cadastradas
$sqlCount = "SELECT COUNT(*) AS total FROM Sobremesas";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br>Total de sobremesas: " . $linhaCount['total'] . "<br>";

// 8. Fechar conexão
$conn->close();
?>
