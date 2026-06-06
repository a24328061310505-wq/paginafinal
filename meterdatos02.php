<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.cdnfonts.com/css/raleway-5" rel="stylesheet">
    <title>Document</title>

    <style>
        :root {
            --color-de-fondo: #8FDBF7;
            --color-de-letras: #053C5E;
            --color-de-barra: #A31621;
            --color-de-botones: #1F7A8C;
            --color-extra: #DB222A;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--color-de-letras); /* Fondo oscuro */
            color: #ffffff; /* Texto blanco */
        }

        h1, h2 {
            font-family: 'Raleway', sans-serif;
            color: yellow; /* Naranja/Amarillo característico de Batman */
        }

        form {
            width: 50%;
            margin: auto;
            padding: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #ffffff; /* Texto blanco */
        }

        input[type="text"], 
        input[type="date"], 
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid var(--color-extra); /* Borde naranja */
            border-radius: 5px;
            background-color: #f1f1f1; /* Fondo oscuro */
            color: #000; /* Texto negro para lectura */
        }

        input[type="submit"] {
            background-color: yellow; /* Fondo naranja para el botón */
            color: #000; /* Texto blanco */
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Estilo para los campos ocultos */
        input[type="hidden"] {
            display: none;
        }

        /* Estilo para el mensaje de éxito o error */
        #mensaje {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
        }

        /* Estilo para el fondo de Batman */
        body::before {
            content: "";
            background-image: url('superman.jpg'); /* Reemplaza ruta a tu imagen */
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.3;
            z-index: -1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid var(--color-extra);
        }

        tr:nth-child(even) {
            background-color: var(--color-de-letras);
        }

        tr:nth-child(odd) {
            background-color: #022234;
        }
    </style>
</head>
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
<body>

    <h1>Introduce los datos:</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formulario">
        <label for="nombre">Nombre del Superhéroe:</label>
        <input type="text" name="nombre" required><br>

        <label for="personaje">Personaje:</label>
        <input type="text" name="personaje" required><br>

        <label for="altura">Altura:</label>
        <input type="text" name="altura" required><br>

        <label for="peso">Peso:</label>
        <input type="text" name="peso" required><br>

        <label for="poderes">Poderes:</label>
        <input type="text" name="poderes" required><br>

        <label for="sexo">Sexo:</label>
        <input type="text" name="sexo" required><br>

        <label for="debilidad">Debilidad:</label>
        <input type="text" name="debilidad" required><br>

        <label for="creation">Fecha de Creación:</label>
        <input type="date" name="creation" required><br>

        <label for="biografia">Biografía:</label>
        <textarea name="biografia" required></textarea><br>

        <input type="submit" value="Guardar Datos">
    </form>

    <?php
    // Configuración de conexión
    $username = "root";
    $password = "";
    $servername = "localhost";
    $database = "ironman"; // Asegúrate de que esta base de datos exista

    $conexion = mysqli_connect($servername, $username, $password, $database);

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Variables desde el formulario
        $snombreal = $_POST['nombre'];
        $spersonaje = $_POST['personaje'];
        $saltura = $_POST['altura'];
        $speso = $_POST['peso'];
        $spoderes = $_POST['poderes'];
        $ssexo = $_POST['sexo'];
        $sdebilidad = $_POST['debilidad'];
        $screation = $_POST['creation'];
        $sbiografia = $_POST['biografia'];

        $sql = "INSERT INTO personajes (nombrereal, personaje, altura, peso, poderes, sexo, debilidad, creation, biografia) 
                VALUES ('$snombreal', '$spersonaje', '$saltura', '$speso', '$spoderes', '$ssexo', '$sdebilidad', '$screation', '$sbiografia')";

        if (mysqli_query($conexion, $sql)) {
            echo "<p id='mensaje'>Nuevo personaje creado con éxito.</p>";
        } else {
            echo "Error al agregar el nuevo personaje: " . mysqli_error($conexion);
        }
    }

    // Mostrar datos de la tabla
    $sql_mostrar = "SELECT * FROM personajes";
    $resultado = mysqli_query($conexion, $sql_mostrar);

    if (mysqli_num_rows($resultado) > 0) {
        echo "<table>";
        echo "<tr>
                <th>Nombre</th>
                <th>Personaje</th>
                <th>Altura</th>
                <th>Peso</th>
                <th>Poderes</th>
                <th>Sexo</th>
                <th>Debilidad</th>
                <th>Creación</th>
                <th>Biografía</th>
              </tr>";

        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            echo "<td>" . $fila['nombrereal'] . "</td>";
            echo "<td>" . $fila['personaje'] . "</td>";
            echo "<td>" . $fila['altura'] . "</td>";
            echo "<td>" . $fila['peso'] . "</td>";
            echo "<td>" . $fila['poderes'] . "</td>";
            echo "<td>" . $fila['sexo'] . "</td>";
            echo "<td>" . $fila['debilidad'] . "</td>";
            echo "<td>" . $fila['creacion'] . "</td>";
            echo "<td>" . $fila['biografia'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No se encontraron personajes en la base de datos.</p>";
    }

    mysqli_close($conexion);
    ?>
</body>
</html>
