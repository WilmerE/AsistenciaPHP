<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
    h1 { color: #333; }
    .menu { display: flex; gap: 20px; margin-top: 20px; }
    .btn {
        padding: 15px 25px;
        background: #007BFF;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background 0.3s;
    }
    .btn:hover { background: #0056b3; }
    .topbar { display: flex; justify-content: space-between; align-items: center; }
  </style>
</head>
<body>
  <div class="topbar">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
    <a class="btn" href="/auth/logout">Cerrar sesión</a>
  </div>
  <div class="menu">
    <a class="btn" href="/lista/index">Lista</a>
    <a class="btn" href="/asistencia/index">Asistencias</a>
    <a class="btn" href="/dashboard/users">Ver usuarios</a>
  </div>
</body>
</html>