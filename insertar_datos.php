<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: capturador.php");
    exit();
}

$username = "root";  //Sebastian Lopez Roa
$password = "";
$server = "localhost";
$database = "roa";

// Intentar conectar a la base de datos "roa", si falla intentar con "superheroe"
$conexion = new mysqli($server, $username, $password, $database);
if ($conexion->connect_error) {
    $database = "superheroe";
    $conexion = new mysqli($server, $username, $password, $database);
    if ($conexion->connect_error) {
        die("conexion fallida: " . $conexion->connect_error);
    }
}

// Obtener datos del formulario
$nombre = htmlspecialchars($_POST['nombre'] ?? '');
$alias = htmlspecialchars($_POST['alias'] ?? '');
$fechacreacion = htmlspecialchars($_POST['fechadecreacion'] ?? $_POST['fecha_creacion'] ?? '');
$descripcion = htmlspecialchars($_POST['descripcion'] ?? '');

$comics_raw = $_POST['comics'] ?? '';
$superpoderes_raw = $_POST['superpoderes'] ?? '';

// Si los cómics y superpoderes vienen como texto separado por comas, los convertimos a array
if (is_array($comics_raw)) {
    $comics = $comics_raw;
} else {
    $comics = array_filter(array_map('trim', explode(',', $comics_raw)));
}

if (is_array($superpoderes_raw)) {
    $superpoderes = $superpoderes_raw;
} else {
    $superpoderes = array_filter(array_map('trim', explode(',', $superpoderes_raw)));
}

// Insertar personaje en la tabla personajes
// Para soportar bases de datos con Personajes o personajes (sensible a mayúsculas/minúsculas en Windows/Linux)
// Consultar si la tabla es Personajes o personajes
$tabla_personajes = "personajes";
$check_table = $conexion->query("SHOW TABLES LIKE 'Personajes'");
if ($check_table && $check_table->num_rows > 0) {
    $tabla_personajes = "Personajes";
}

$sql_personaje = "INSERT INTO $tabla_personajes (nombre, alias, fechacreacion, descripcion) VALUES (?, ?, ?, ?)";
// Si la base de datos es la de superheroe, las columnas suelen ser Nombre, Alias, FechaDeCreacion, Descripcion
if ($database === "superheroe") {
    $sql_personaje = "INSERT INTO $tabla_personajes (Nombre, Alias, FechaDeCreacion, Descripcion) VALUES (?, ?, ?, ?)";
}

$stmt = $conexion->prepare($sql_personaje);
$stmt->bind_param("ssss", $nombre, $alias, $fechacreacion, $descripcion);
$stmt->execute();
$personaje_id = $stmt->insert_id;
$stmt->close();

// Detectar nombres de tablas para Comics / Comics y Relaciones
$tabla_comics = "comics";
$check_comics = $conexion->query("SHOW TABLES LIKE 'Comics'");
if ($check_comics && $check_comics->num_rows > 0) {
    $tabla_comics = "Comics";
}

$tabla_personajecomic = "personajecomic";
$check_pc = $conexion->query("SHOW TABLES LIKE 'PersonajeComic'");
if ($check_pc && $check_pc->num_rows > 0) {
    $tabla_personajecomic = "PersonajeComic";
}

// Insertar cómics en la tabla Comics y relacionarlos con el personaje
foreach ($comics as $comic_titulo) {
    $comic_titulo = trim($comic_titulo);
    if (empty($comic_titulo)) continue;

    $comic_id = null;
    // Verificar si el cómic ya existe
    $col_titulo = ($database === "superheroe") ? "Titulo" : "titulo";
    $col_comic_id = ($database === "superheroe") ? "ComicID" : "comicID";
    
    $sql_comic = "SELECT $col_comic_id FROM $tabla_comics WHERE $col_titulo = ?";
    $stmt = $conexion->prepare($sql_comic);
    $stmt->bind_param("s", $comic_titulo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $comic_id = $result->fetch_assoc()[$col_comic_id];
    } else {
        // Insertar el cómic si no existe
        $sql_insert_comic = "INSERT INTO $tabla_comics ($col_titulo) VALUES (?)";
        $stmt_insert = $conexion->prepare($sql_insert_comic);
        $stmt_insert->bind_param("s", $comic_titulo);
        $stmt_insert->execute();
        $comic_id = $stmt_insert->insert_id;
        $stmt_insert->close();
    }
    $stmt->close();

    if ($comic_id && $personaje_id) {
        // Relacionar el personaje con el cómic
        $col_pid = ($database === "superheroe") ? "PersonajeID" : "personajeID";
        $col_cid = ($database === "superheroe") ? "ComicID" : "comicID";
        $sql_personaje_comic = "INSERT INTO $tabla_personajecomic ($col_pid, $col_cid) VALUES (?, ?)";
        $stmt_relacion = $conexion->prepare($sql_personaje_comic);
        $stmt_relacion->bind_param("ii", $personaje_id, $comic_id);
        $stmt_relacion->execute();
        $stmt_relacion->close();
    }
}

// Detectar nombres de tablas para Superpoderes
$tabla_superpoderes = "superpoderes";
$check_sp = $conexion->query("SHOW TABLES LIKE 'Superpoderes'");
if ($check_sp && $check_sp->num_rows > 0) {
    $tabla_superpoderes = "Superpoderes";
}

$tabla_personajesuperpoder = "personajesuperpoder";
$check_psp = $conexion->query("SHOW TABLES LIKE 'PersonajeSuperpoder'");
if ($check_psp && $check_psp->num_rows > 0) {
    $tabla_personajesuperpoder = "PersonajeSuperpoder";
}

// Insertar superpoderes en la tabla Superpoderes y relacionarlos con el personaje
foreach ($superpoderes as $superpoder_nombre) {
    $superpoder_nombre = trim($superpoder_nombre);
    if (empty($superpoder_nombre)) continue;

    $superpoder_id = null;
    // Verificar si el superpoder ya existe
    $col_nombre_sp = ($database === "superheroe") ? "Nombre" : "nombre";
    $col_sp_id = ($database === "superheroe") ? "SuperpoderID" : "superpoderID";

    $sql_superpoder = "SELECT $col_sp_id FROM $tabla_superpoderes WHERE $col_nombre_sp = ?";
    $stmt = $conexion->prepare($sql_superpoder);
    $stmt->bind_param("s", $superpoder_nombre);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $superpoder_id = $result->fetch_assoc()[$col_sp_id];
    } else {
        // Insertar el superpoder si no existe
        $sql_insert_superpoder = "INSERT INTO $tabla_superpoderes ($col_nombre_sp) VALUES (?)";
        $stmt_insert = $conexion->prepare($sql_insert_superpoder);
        $stmt_insert->bind_param("s", $superpoder_nombre);
        $stmt_insert->execute();
        $superpoder_id = $stmt_insert->insert_id;
        $stmt_insert->close();
    }
    $stmt->close();

    if ($superpoder_id && $personaje_id) {
        // Relacionar el personaje con el superpoder
        $col_pid = ($database === "superheroe") ? "PersonajeID" : "personajeID";
        $col_sid = ($database === "superheroe") ? "SuperpoderID" : "superpoderID";
        $sql_personaje_superpoder = "INSERT INTO $tabla_personajesuperpoder ($col_pid, $col_sid) VALUES (?, ?)";
        $stmt_relacion = $conexion->prepare($sql_personaje_superpoder);
        $stmt_relacion->bind_param("ii", $personaje_id, $superpoder_id);
        $stmt_relacion->execute();
        $stmt_relacion->close();
    }
}

// Cerrar la conexión
$conexion->close();

// Redireccionar a la página de visualización de Superhéroes
header("Location: relacionales01.php");
exit();
?>
