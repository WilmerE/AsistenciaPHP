<!doctype html>
<html>
<head><meta charset="utf-8"><title>Formulario Colaborador</title></head>
<body>
<h1><?= isset($colaborador) ? 'Editar' : 'Nuevo' ?> Colaborador</h1>
<form method="post">
  <label>Nombre: <input name="nombre" required value="<?= isset($colaborador) ? htmlspecialchars($colaborador['nombre']) : '' ?>"></label><br>
  <label>Apellido: <input name="apellido" value="<?= isset($colaborador) ? htmlspecialchars($colaborador['apellido']) : '' ?>"></label><br>
  <label>Fecha Nac: <input type="date" name="fecha_nacimiento" value="<?= isset($colaborador) ? $colaborador['fecha_nacimiento'] : '' ?>"></label><br>
  <label>Email: <input type="email" name="email" value="<?= isset($colaborador) ? htmlspecialchars($colaborador['email']) : '' ?>"></label><br>
  <label>Usuario: <input name="usuario" value="<?= isset($colaborador) ? htmlspecialchars($colaborador['usuario']) : '' ?>"></label><br>
  <button type="submit">Guardar</button>
</form>
<p><a href="/colaborador/index">Volver</a></p>
</body>
</html>