<!doctype html>
<html>
<head><meta charset="utf-8"><title>Crear Grupo/Rol y Asignar Permisos</title></head>
<body>
<h1>Crear nuevo grupo/rol y asignar permisos</h1>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
  <table>
    <tr>
      <td><label>Nombre del grupo/rol:</label></td>
      <td><input type="text" name="name" required></td>
    </tr>
    <tr>
      <td valign="top"><label>Permisos:</label></td>
      <td>
        <fieldset style="border:1px solid #ccc; padding:10px;">
          <legend>Selecciona los permisos para este grupo</legend>
          <?php if (isset($permissions)) foreach($permissions as $p): ?>
            <label style="display:inline-block; width:220px;">
              <input type="checkbox" name="permissions[]" value="<?= htmlspecialchars($p['id']) ?>">
              <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['codename']) ?>)
            </label>
          <?php endforeach; ?>
        </fieldset>
      </td>
    </tr>
  </table>
  <button type="submit">Crear grupo y asignar permisos</button>
</form>
<p><a href="/auth/register">Volver al registro de usuario</a></p>
</body>
</html>
<?php // Vista para crear un nuevo grupo/rol y asignar permisos en un solo paso ?>
