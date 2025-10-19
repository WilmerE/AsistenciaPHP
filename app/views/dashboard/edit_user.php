<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Colaborador</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    label { display:block; margin-top:8px; }
    .btn { display:inline-block; padding:8px 12px; background:#007BFF; color:#fff; border-radius:6px; text-decoration:none; }
  </style>
</head>
<body>
  <a class="btn" href="/dashboard/users">&larr; Volver</a>
  <h1>Editar colaborador: <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h1>

  <form method="post" enctype="multipart/form-data">
    <label>Nombre: <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>"></label>
    <label>Apellido: <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>"></label>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>"></label>
    <label>Fecha de nacimiento: <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>"></label>
    <label>Género:
      <select name="genero">
        <option value="">--</option>
        <option value="M" <?= $user['genero']=='M' ? 'selected' : '' ?>>Masculino</option>
        <option value="F" <?= $user['genero']=='F' ? 'selected' : '' ?>>Femenino</option>
      </select>
    </label>

    <?php if ($roles['is_admin'] || $roles['is_docente'] || $roles['is_encargado']): ?>
      <label>DPI: <input type="text" name="dpi" value="<?php
        // intentar obtener DPI de la tabla correspondiente
        if ($roles['is_admin']) echo htmlspecialchars($adminModel->getDpi($user['id']));
        elseif ($roles['is_docente']) echo htmlspecialchars($docModel->getDpi($user['id']));
        elseif ($roles['is_encargado']) echo htmlspecialchars($encModel->getDpi($user['id']));
      ?>"></label>
    <?php endif; ?>

    <?php if ($roles['is_estudiante']): ?>
      <label>Foto de perfil: <input type="file" name="foto_perfil" accept="image/*"></label>
      <label>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="60"><?= htmlspecialchars($estModel->getByUserId($user['id'])['descripcion'] ?? '') ?></textarea>
      </label>
    <?php endif; ?>

    <label><input type="checkbox" name="is_staff" <?= $user['is_staff'] ? 'checked' : '' ?>> Es staff</label>
    <label><input type="checkbox" name="is_active" <?= $user['is_active'] ? 'checked' : '' ?>> Activo</label>
    <label><input type="checkbox" name="is_superuser" <?= $user['is_superuser'] ? 'checked' : '' ?>> Superusuario</label>

    <button type="submit" class="btn">Guardar cambios</button>
  </form>

</body>
</html>