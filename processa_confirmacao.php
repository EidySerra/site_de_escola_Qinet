<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituicao";

// Conecta ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Obtém dados do formulário
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$curso = $_POST['curso'];
$classe_frequentada = $_POST['classe_frequentada'];
$classe_a_ser_frequentada = $_POST['classe_a_ser_frequentada '];

// Insere os dados na tabela de matrículas
$sql = "INSERT INTO confirmacao (nome, nome_encarregado, telefone, curso, classe) VALUES ('$nome', '$telefone', '$curso', '$classe_frequentada', '$classe_a_ser_frequentadaclasse')";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_aluno.php?nome=$nome");
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}


$conn->close();
?>