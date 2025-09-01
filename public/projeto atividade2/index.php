<?php
$imagem = "filme.png";

$filme = "";
$genero = "";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $filme = $_POST["filme"];
    $genero = $_POST["genero"];

    if (strtolower($genero) == "terror") {
        $mensagem = '<p style="color: red;">Atenção! Filme de Terror cadastrado.</p>';
    } elseif (strtolower($genero) == "comédia" || strtolower($genero) == "comedia") {
        $mensagem = '<p style="color: green;">Esse filme promete boas risadas!</p>';
    }
}
?>

<?php include "cabecalho.php"; ?>

<!-- Exibir imagem no topo -->
      <img src="<?php echo $imagem; ?>" alt="Imagem do Filme" style="width:200px;"><br><br>

<form action="index.php" method="POST">
    <label>Nome do Filme:</label><br>
    <input type="text" name="filme" required><br><br>

    <label>Gênero:</label><br>
    <input type="text" name="genero" required><br><br>

    <input type="submit" value="Enviar">
</form>

<br>

<?php
if (!empty($filme) && !empty($genero)) {
    echo "<p>Filme cadastrado: <strong>$filme</strong> (<em>$genero</em>)</p>";
    echo $mensagem;
}
?>

<?php include "rodape.php"; ?>