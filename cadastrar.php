<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mymovies";

    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check connection
    //if (!$conn) {
    //die("Connection failed: " . mysqli_connect_error());
    //}
    //echo "Connected successfully";

    $sql = "SELECT * FROM movies";
    $result = $conn->query($sql);
    mysqli_num_rows($result);
   
            // echo "Nome: " . $row['titulo'] . " - Diretor: " . $row['diretor'] . " - Descrição: " . $row['descricao'] . "<br>" ;
       

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar filmes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <main class="container mt-5 flex-direction-column">
        <form>
            <div class="mb-3">
                <label class="form-label">Título do Filme</label>
                <input type="text" class="form-control" id="titulo" placeholder="Escreva aqui">
            </div>
            <div class="mb-3">
                <label class="form-label">Diretor</label>
                <input type="text" class="form-control" id="diretor" placeholder="Escreva aqui">
            </div>
            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea type="textarea" class="form-control" id="descricaos" placeholder="Escreva aqui"></textarea>
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Procure a imagem do filme</label>
                <input class="form-control" type="file" id="formFile">
            </div>
            <button type="submit" class="btn" style="background-color: #B495DB;">Cadastrar</button>
        </form>
    </main>
    <?php 

    ?>
</body>
</html>