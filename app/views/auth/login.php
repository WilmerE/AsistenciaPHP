<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <style>
    /* Estilos para el formulario de login */
    body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; font-family: Arial; }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      width: 300px;
    }
    .login-box h1 { margin-bottom: 20px; }
    .login-box input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
    .login-box button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .login-box button:hover { background: #0056b3; }
    .error { color: red; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h1>Iniciar sesión</h1>
    <?php // Muestra mensaje de error si existe ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
      <!-- Campo para el nombre de usuario -->
      <input type="text" name="username" placeholder="Usuario" required>
      <!-- Campo para la contraseña -->
      <input type="password" name="password" placeholder="Contraseña" required>
      <button type="submit">Entrar</button>
    </form>
    <!-- Enlace para registrar un nuevo usuario -->
    <p><a href="/auth/register">Registrar usuario</a></p>
  </div>
</body>
</html>