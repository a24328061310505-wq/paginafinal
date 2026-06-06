<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meter Datos - Emiliano</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: linear-gradient(135deg, #0d0221, #1a0533, #0d0221);
        color: #e2e8f0;
        font-family: 'Rajdhani', sans-serif;
        min-height: 100vh;
    }
    h1 {
        font-family: 'Orbitron', sans-serif;
        color: #38bdf8;
        text-align: center;
        font-size: 2.5rem;
        text-shadow: 0 0 20px rgba(56,189,248,0.5);
        margin: 30px 0 10px;
    }
    .navbar {
        background: rgba(13,2,33,0.95) !important;
        border-bottom: 2px solid #38bdf8;
        backdrop-filter: blur(10px);
    }
    .navbar-brand {
        color: #38bdf8 !important;
        font-family: 'Orbitron', sans-serif;
    }
    .navbar a {
        color: #e2e8f0 !important;
        font-weight: 600;
        transition: 0.3s;
    }
    .navbar a:hover {
        color: #38bdf8 !important;
    }
    .dropdown-menu {
        background: #0d0221;
        border: 1px solid #38bdf8;
    }
    .dropdown-item {
        color: #e2e8f0 !important;
    }
    .dropdown-item:hover {
        background: rgba(56,189,248,0.2) !important;
        color: #38bdf8 !important;
    }
    .container-options {
        max-width: 900px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .section-title {
        font-family: 'Orbitron', sans-serif;
        color: #7dd3fc;
        font-size: 1.2rem;
        text-align: center;
        margin-bottom: 30px;
        letter-spacing: 2px;
    }
    .option-card {
        background: rgba(13,2,33,0.9);
        border: 1px solid rgba(56,189,248,0.3);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 25px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .option-card:hover {
        transform: translateY(-5px);
        border-color: #38bdf8;
        box-shadow: 0 10px 30px rgba(56,189,248,0.2);
    }
    .option-icon {
        font-size: 48px;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(56,189,248,0.1);
        border-radius: 50%;
        border: 2px solid rgba(56,189,248,0.3);
    }
    .option-content {
        flex: 1;
    }
    .option-content h3 {
        font-family: 'Orbitron', sans-serif;
        color: #38bdf8;
        font-size: 1.3rem;
        margin-bottom: 8px;
    }
    .option-content p {
        color: #94a3b8;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    .btn-option {
        background: linear-gradient(90deg, #1d4ed8, #38bdf8);
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-option:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(56,189,248,0.4);
    }
    </style>
</head>
<body>

<h1>📊 Meter Datos</h1>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.html">Inicio</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <!-- UNIDAD 1 -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">📂 Unidad 1</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="relacionales03.php">🎸 Bandas de Rock</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="formulario_bandas.php">➕ Agregar Banda</a></li>
            <li><a class="dropdown-item" href="insertar_datos.php">➕ Meter Datos</a></li>
          </ul>
        </li>
        <!-- UNIDAD 2 -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">📂 Unidad 2</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="relacionales01.php">🦸 Superhéroes</a></li>
            <li><a class="dropdown-item" href="relacionales02.php">🎬 Cine</a></li>
            <li><a class="dropdown-item" href="form.php">🎌 Anime</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="capturador.php">➕ Agregar Personaje</a></li>
            <li><a class="dropdown-item" href="formulario_cine.php">➕ Agregar Película</a></li>
          </ul>
        </li>
        <!-- UNIDAD 3 -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">📂 Unidad 3</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="peliculas.html">🎥 Películas</a></li>
            <li><a class="dropdown-item" href="pokedext.html">🔮 Pokédex</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-options">
  <h2 class="section-title">Selecciona qué tipo de datos deseas agregar</h2>
  
  <div class="option-card">
    <div class="option-icon">🦸</div>
    <div class="option-content">
      <h3>Superhéroes</h3>
      <p>Agregar personajes, cómics y superpoderes a la base de datos</p>
      <a href="capturador.php" class="btn-option">Ir al Formulario</a>
    </div>
  </div>

  <div class="option-card">
    <div class="option-icon">🎬</div>
    <div class="option-content">
      <h3>Cine</h3>
      <p>Agregar películas, directores y actores al sistema</p>
      <a href="formulario_cine.php" class="btn-option">Ir al Formulario</a>
    </div>
  </div>

  <div class="option-card">
    <div class="option-icon">🎸</div>
    <div class="option-content">
      <h3>Bandas de Rock</h3>
      <p>Agregar bandas, álbumes, canciones e integrantes</p>
      <a href="formulario_bandas.php" class="btn-option">Ir al Formulario</a>
    </div>
  </div>

  <div class="option-card">
    <div class="option-icon">🎌</div>
    <div class="option-content">
      <h3>Anime</h3>
      <p>Registrar nuevos animes con sus detalles</p>
      <a href="form.php" class="btn-option">Ir al Formulario</a>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
