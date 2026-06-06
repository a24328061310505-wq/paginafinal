<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style> @import url( ' https://fonts.cdnfonts.com/css/supernova-2 ' ); </style > 
    <style>@import url('https://fonts.cdnfonts.com/css/butlermations-crazy');</style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap-theme.min.css">
    <link href="https://fonts.cdnfonts.com/css/butlermations-crazy" rel="stylesheet">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script>
    <title>Document</title>
</head>
<body>
    <style>
    :root{
            --color-de-boton:#b11313;
            --color-de-letra: #c6cbd6ff;
            --color-de-barra:#7fa6b3;
            --color-de-fondo: #e10600;
            ---color-extra:#d22020;    
    }
    body{
        font-family: 'Butlermations Crazy', sans-serif;
        background-color: var(--color-de-letra);
        color: #ffffff
    }
    h1{
        color: var(--color-extra);
    }
    form{
        width: 50%;
        margin: auto;
    }
    label{
        display: block;
        margin-bottom: 8px;
        color: #ffffff
    }
    input[type="text"],
    input[type="date"],
    textarea{
        width: 60%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ffffff;  
        border-radius: 5px;
        background-color: #1d3557;  
        color: #fff;
    }
    input[type="submit"]{
        background-color: var(--color-de-fondo);
        color: #ffffff;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="hidden"]{
        display: none;
    }
    #mensaje{
        margin-top: 20px;
        padding: 10px;
        border-radius: 5px;
    }
    body::before{
        content:"";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: url("spiderman.jpg") center/cover no-repeat;
        opacity: 0.3;
    }
    table{ 
        width: 100%;
        border-collapse: collapse;
        margin-top : 20px;
        font-size: 10px;
    }
    th, td{
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid var(--color-de-barra);
    }
    th{
        background-color: var(--color-de-barra);
        color: var(--color-de-letra);
    } 
    tr:nth-child(even){
        background-color: var(--color-extra);
    }
    tr:nth-child(odd){
        background-color: var(--color-de-fondo);
    }
    body{
        background-color:var(--color-de-barra);
    }
    
    </style>
  <div class="container"></div>
    <nav class="navbar navbar-light" style="background-color: var(--color-de-letra);">
      <div class="container">
        <a class="navbar-brand" href="index.html" style="color: black; font-family: 'La unica', sans-serif;">Inicio</a>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="nav navbar-nav">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
        role="button" data-toggle="dropdown" aria-haspopup="true" 
        aria-expanded="false">Unidad 1</a>
              <div class="dropdown-menu"
              aria-labelledby="nadvarDripdownMenuLink">
               <a class="dropdown-item" href="mostrar.php">Mostrar</a><br>
               <a class="dropdown-item" href="meterdatos01.php">Meter Datos</a><br>
            </div>
            </li>
                 <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
        role="button" data-toggle="dropdown" aria-haspopup="true" 
        aria-expanded="false">Unidad 2</a>
              <div class="dropdown-menu"
              aria-labelledby="nadvarDripdownMenuLink">
               <a class="dropdown-item" href="relaciones01.php">Relaciones 1</a><br>
               <a class="dropdown-item" href="relaciones02.php">Relaciones 2</a><br>
               <a class="dropdown-item" href="capturadedatosrelacionados.php">Captura de Datos</a><br>
            </div>
            </li>
                 <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
        role="button" data-toggle="dropdown" aria-haspopup="true" 
        aria-expanded="false">Unidad 3</a>
              <div class="dropdown-menu"
              aria-labelledby="nadvarDripdownMenuLink">
               <a class="dropdown-item" href="pokedex.html">POKEDEX</a><br>
               <a class="dropdown-item" href="peliculas.html">películas</a><br>
               <a class="dropdown-item" href="flavorverse.html">Biblia Verse</a><br>
            </div>
            </li>
        </div>
      </div>
      </li>  
      </ul>
      </div>
    </nav>
  </div>
    <h2>Introduce los datos:</h2>
    <form action= "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" 
    method="post" id="formulario">
    <label for="nombre_real">Nombre Real:</label>
    <input type="text"  name="nombre_real" required><br>
    <label for="personaje">Personaje:</label>
    <input type="text"  name="personaje" required><br>
    <label for="altura">Altura:</label>
    <input type="text"  name="altura" required><br>
    <label for="peso">Peso:</label>
    <input type="text"  name="peso" required><br>
    <label for="poderes">Poderes:</label>
    <input type="text"  name="poderes" required><br>
    <label for="debilidades">Debilidades:</label>
    <input type="text"  name="debilidades" required><br>
    <label for="sexo">Sexo:</label>
    <input type="text"  name="sexo" required><br>
    <label for="creacion">Creación:</label>
    <input type="date"  name="creacion" required><br>
    <label for="descripcion">Biografia:</label>
    <textarea name="bibliografia" required></textarea><br>
    <input type="submit" value="Guardar Datos">
<?php

    $username = "root";
    $password = "";
    $server = "localhost";
    $database = "ironman";
    $conexion = new mysqli($server, $username, $password, $database);
    if($conexion->connect_error){
        die("conexion fallida: " . $conexion->connect_error);
    }
    if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre_real = $_POST["nombre_real"];
    $personaje = $_POST["personaje"];
    $altura = $_POST["altura"];
    $peso = $_POST["peso"];
    $poderes = $_POST["poderes"];
    $sexo = $_POST["sexo"];
    $debilidades = $_POST["debilidades"];
    $creacion = $_POST["creacion"];
    $bibliografia = $_POST["bibliografia"];

    $sql = "INSERT INTO personajes (nombre_real, personaje, altura, peso, poderes,
     sexo, debilidades, creación, bibliografía) 
    VALUES ('$nombre_real', '$personaje', '$altura', '$peso', '$poderes','$sexo', 
    '$debilidades', '$creacion', '$bibliografia')";
if($conexion->query($sql) === TRUE){
    echo "Nuevo personaje agregado exitosamente";
}else{
    echo "Error al agregar nuevo Personaje.";
}
}
?>
<?php
$sql_mostrar = "SELECT * FROM personajes";
$resultado = $conexion->query($sql_mostrar);

if($resultado->num_rows > 0){
    echo "<table>";
    echo "<tr>
    <th>ID</th>
    <th>Nombre Real</th>
    <th>Personaje</th>
    <th>Altura</th>
    <th>Peso</th>
    <th>Poderes</th>
    <th>Sexo</th>
    <th>Debilidades</th>
    <th>Creacion</th>
    <th>Bibliografia</th>
    </tr>";
    while($fila = $resultado->fetch_assoc()){
        echo "<tr>
        <td>{$fila["id"]}</td>
        <td>{$fila["nombre_real"]}</td>
        <td>{$fila["personaje"]}</td>
        <td>{$fila["altura"]}</td>
        <td>{$fila["peso"]}</td>
        <td>{$fila["poderes"]}</td>
        <td>{$fila["sexo"]}</td>
        <td>{$fila["debilidades"]}</td>
        <td>{$fila["creación"]}</td>
        <td>{$fila["bibliografía"]}</td>
        </tr>";

    }
    echo "</table>";
} else {
    echo "No se encontraron registros en la base de datos.";

}
?>

</body>
</html>
