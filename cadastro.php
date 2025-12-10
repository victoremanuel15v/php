<?php
$nome = $_POST['nome'];
$anoNascimento = $_POST['Ano'];
$idade = 2025 - $anoNascimento;
require ("conexao.php");
mysqli_select_db($conn,"agenda")or die (mysqli_error($conn));
$inserir = "INSERT INTO alunos (nome, ano_nascimento, idade) VALUES ('$nome', '$anoNascimento', '$idade')";
if (mysqli_query($conn, $inserir)) {
    echo "Registro inserido com sucesso!";
} else {
    echo "Erro ao inserir registro: " . mysqli_error($conn);
}
?>

