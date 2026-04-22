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
    <title>Site de Filmes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <main class="container mt-5 flex-direction-column">
        <a href="./cadastrar.php">
            <button type="button" class="btn " style="background-color: #B495DB;">+ Cadastrar filme novo</button>
        </a>
        <section class="d-flex flex-wrap justify-content-around mt-5">
            <?php  if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){ ?>
                <div class="card mb-5" style="width: 18rem;">
                    <?php  echo '<img src="./images/'.$row['foto']. '" class="card-img-top" alt="...">';?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['titulo']?></h5>
                        <p class="card-text"><?php echo $row['descricao']?></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><?php echo $row['diretor']?></li>
                    </ul>
                </div>
            <?php  } } ?>
        </section>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>