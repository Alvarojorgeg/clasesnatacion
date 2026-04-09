<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Página no encontrada</title>
  <style>
    :root {
      --primary: #25d366;
      --accent: #0072ff;
      --light-bg: #f0f9ff;
      --muted: #e0f7fa;
      --text: #003366;
    }
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      height: 100vh;
      background: var(--light-bg);
      font-family: 'Segoe UI', sans-serif;
      color: var(--text);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
      flex-direction: column;
    }
    h1 {
      font-size: clamp(2rem, 5vw, 3.5rem);
      color: var(--accent);
      margin-bottom: 1rem;
    }
    p {
      font-size: clamp(1rem, 3vw, 1.5rem);
      margin-bottom: 2rem;
    }
    a {
      display: inline-block;
      padding: 0.9rem 2rem;
      background: var(--primary);
      color: #fff;
      text-decoration: none;
      border-radius: 50px;
      font-weight: bold;
      font-size: 1rem;
      transition: background 0.3s ease;
    }
    a:hover {
      background: #1ebe5d;
    }
  </style>
</head>
<body>

  <h1>¡Ups! Página no encontrada</h1>
  <p>Esta página aún no está creada o no existe.</p>
  <a href="<?php echo $base_url; ?>/index.php">Ir al Inicio</a>

</body>
</html>
