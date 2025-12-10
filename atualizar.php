<?php
require("conexao.php");
$id = $_POST['id'];
$nome =$_POST['nome'];
$anoNascimento = $_POST['Ano'];
$idade = $_POST['idade'];
$sql = "UPDATE usuario SET nome='$nome', ano_nascimento='$anoNascimento', idade='$idade' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registro atualizado com sucesso!');</script>";
    echo "<script>window.location.href = 'consulta.php';</script>";
} else {
    echo "Erro ao atualizar registro: " . mysqli_error($conn);
} 
?>