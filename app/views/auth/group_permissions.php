<!doctype html>
<html>
<head><meta charset="utf-8"><title>Asignar permisos a grupo</title></head>
<body>
<h1>Asignar permisos a grupo/rol</h1>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
  <label>Selecciona grupo/rol:
    <select name="group_id" required>
      <option value="">-- Selecciona un grupo --</option>
      <?php if (isset($groups)) foreach($groups as $g): ?>
        <option value="<?= htmlspecialchars($g['id']) ?>" <?= (isset($selected_group) && $selected_group == $g['id']) ? 'selected' : '' ?>><?= htmlspecialchars($g['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br><br>
  <fieldset>
    <legend>Permisos disponibles:</legend>
    <?php if (isset($permissions)) foreach($permissions as $p): ?>
      <label>
        <input type="checkbox" name="permissions[]" value="<?= htmlspecialchars($p['id']) ?>"
        <?php if (isset($group_permissions) && in_array($p['id'], $group_permissions)) echo 'checked'; ?>>
        <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['codename']) ?>)
      </label><br>
    <?php endforeach; ?>
  </fieldset>
  <button type="submit">Asignar permisos</button>
</form>
<p><a href="/auth/register">Volver al registro de usuario</a></p>
</body>
</html>
<?php // Vista para asignar permisos a un grupo/rol ?>
