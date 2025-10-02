<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Registro de usuario</title>
  <style>
    .inline-group { margin-bottom: 10px; }
    .inline-group input { margin-right: 5px; }
    .add-btn { margin-left: 10px; }
  </style>
  <script>
    // JS para agregar campos de dirección y teléfono dinámicamente
    function addDireccion() {
      var container = document.getElementById('direcciones-container');
      var div = document.createElement('div');
      div.className = 'inline-group';
      div.innerHTML = `
        <select name="tipo_direccion[]" required>
          <option value="C">Casa</option>
          <option value="T">Trabajo</option>
          <option value="O">Otro</option>
        </select>
        <input type="text" name="direccion[]" placeholder="Dirección" required>
        <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
      `;
      container.appendChild(div);
    }
    function addTelefono() {
      var container = document.getElementById('telefonos-container');
      var div = document.createElement('div');
      div.className = 'inline-group';
      div.innerHTML = `
        <select name="tipo_telefono[]" required>
          <option value="C">Casa</option>
          <option value="T">Trabajo</option>
          <option value="O">Otro</option>
        </select>
        <input type="text" name="telefono[]" placeholder="Número" required>
        <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
      `;
      container.appendChild(div);
    }

    document.addEventListener('DOMContentLoaded', function() {
      // Autocompletar usuario
      function generarUsuario() {
        const nombre = document.getElementById('first_name').value.trim().split(' ');
        const apellidos = document.getElementById('last_name').value.trim().split(' ');
        const fecha = document.getElementById('fecha_nacimiento').value;
        let usuario = '';
        if (nombre.length > 0 && apellidos.length > 0 && fecha) {
          const inicialNombre = nombre[0][0] ? nombre[0][0].toLowerCase() : '';
          const primerApellido = apellidos[0] ? apellidos[0].toLowerCase() : '';
          let inicialSegundoApellido = '.';
          if (apellidos.length > 1 && apellidos[1]) {
            inicialSegundoApellido = apellidos[1][0].toLowerCase();
          }
          const dia = fecha.split('-')[2] || '';
          usuario = inicialNombre + primerApellido + inicialSegundoApellido + dia;
        }
        document.getElementById('username').value = usuario;
      }
      document.getElementById('first_name').addEventListener('input', generarUsuario);
      document.getElementById('last_name').addEventListener('input', generarUsuario);
      document.getElementById('fecha_nacimiento').addEventListener('input', generarUsuario);
    });
  </script>
</head>
<body>
<h1><?= isset($user) ? 'Editar usuario' : 'Registro de usuario' ?></h1>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
  <!-- Datos personales -->
  <fieldset style="margin-top:15px;">
    <legend>Datos personales</legend>
    <label>Usuario: <input type="text" name="username" id="username" readonly required value="<?= isset($user) ? htmlspecialchars($user['username']) : '' ?>"></label><br>
    <small style="color: #555; display:block; margin-bottom:8px;">Este campo se autocompleta al ingresar nombre, apellidos y fecha de nacimiento.</small>
    <label>Email: <input type="email" name="email" value="<?= isset($user) ? htmlspecialchars($user['email']) : '' ?>"></label><br>
    <label>Nombre: <input type="text" name="first_name" id="first_name" value="<?= isset($user) ? htmlspecialchars($user['first_name']) : '' ?>"></label><br>
    <label>Apellido: <input type="text" name="last_name" id="last_name" value="<?= isset($user) ? htmlspecialchars($user['last_name']) : '' ?>"></label><br>
    <?php if (!isset($user)): ?>
    <label>Contraseña: <input type="password" name="password" required></label><br>
    <label>Confirmar: <input type="password" name="password_confirm" required></label><br>
    <?php endif; ?>
    <label>Fecha de nacimiento: <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required value="<?= isset($user) ? htmlspecialchars($user['fecha_nacimiento']) : '' ?>"></label><br>
    <label>Género:
      <select name="genero" required>
        <option value="">-- Selecciona --</option>
        <option value="M" <?= (isset($user) && $user['genero'] == 'M') ? 'selected' : '' ?>>Masculino</option>
        <option value="F" <?= (isset($user) && $user['genero'] == 'F') ? 'selected' : '' ?>>Femenino</option>
      </select>
    </label><br>
    <label>Tipo de usuario:
      <select name="tipo_usuario" id="tipo_usuario" onchange="document.getElementById('colaborador-extra').style.display = this.value === 'colaborador' ? 'block' : 'none';">
        <option value="">-- Selecciona tipo --</option>
        <option value="administrador" <?= (isset($user) && $user['tipo_usuario'] == 'administrador') ? 'selected' : '' ?>>Administrador</option>
        <option value="docente" <?= (isset($user) && $user['tipo_usuario'] == 'docente') ? 'selected' : '' ?>>Docente</option>
        <option value="encargado" <?= (isset($user) && $user['tipo_usuario'] == 'encargado') ? 'selected' : '' ?>>Encargado</option>
        <option value="estudiante" <?= (isset($user) && $user['tipo_usuario'] == 'estudiante') ? 'selected' : '' ?>>Estudiante</option>
        <option value="colaborador" <?= (isset($user) && $user['tipo_usuario'] == 'colaborador') ? 'selected' : '' ?>>Colaborador</option>
      </select>
    </label><br>
  </fieldset>

  <!-- Sección de direcciones -->
  <fieldset style="margin-top:15px;">
    <legend>Direcciones</legend>
    <div id="direcciones-container">
      <?php if (isset($direcciones) && count($direcciones) > 0): ?>
        <?php foreach ($direcciones as $dir): ?>
          <div class="inline-group">
            <select name="tipo_direccion[]" required>
              <option value="C" <?= $dir['tipo_direccion'] == 'C' ? 'selected' : '' ?>>Casa</option>
              <option value="T" <?= $dir['tipo_direccion'] == 'T' ? 'selected' : '' ?>>Trabajo</option>
              <option value="O" <?= $dir['tipo_direccion'] == 'O' ? 'selected' : '' ?>>Otro</option>
            </select>
            <input type="text" name="direccion[]" placeholder="Dirección" required value="<?= htmlspecialchars($dir['direccion']) ?>">
            <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="inline-group">
          <select name="tipo_direccion[]" required>
            <option value="C">Casa</option>
            <option value="T">Trabajo</option>
            <option value="O">Otro</option>
          </select>
          <input type="text" name="direccion[]" placeholder="Dirección" required>
          <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
        </div>
      <?php endif; ?>
    </div>
    <button type="button" class="add-btn" onclick="addDireccion()">Agregar dirección</button>
  </fieldset>

  <!-- Sección de teléfonos -->
  <fieldset style="margin-top:15px;">
    <legend>Teléfonos</legend>
    <div id="telefonos-container">
      <?php if (isset($telefonos) && count($telefonos) > 0): ?>
        <?php foreach ($telefonos as $tel): ?>
          <div class="inline-group">
            <select name="tipo_telefono[]" required>
              <option value="C" <?= $tel['tipo_telefono'] == 'C' ? 'selected' : '' ?>>Casa</option>
              <option value="T" <?= $tel['tipo_telefono'] == 'T' ? 'selected' : '' ?>>Trabajo</option>
              <option value="O" <?= $tel['tipo_telefono'] == 'O' ? 'selected' : '' ?>>Otro</option>
            </select>
            <input type="text" name="telefono[]" placeholder="Número" required value="<?= htmlspecialchars($tel['numero']) ?>">
            <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="inline-group">
          <select name="tipo_telefono[]" required>
            <option value="C">Casa</option>
            <option value="T">Trabajo</option>
            <option value="O">Otro</option>
          </select>
          <input type="text" name="telefono[]" placeholder="Número" required>
          <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
        </div>
      <?php endif; ?>
    </div>
    <button type="button" class="add-btn" onclick="addTelefono()">Agregar teléfono</button>
  </fieldset>

  <!-- Permisos y grupo -->
  <fieldset style="margin-top:15px;">
    <legend>Grupo y permisos</legend>
    <table style="margin-top:0;">
      <tr>
        <td><label>Grupo/Rol:</label></td>
        <td>
          <select name="group_id">
            <option value="">-- Selecciona un grupo --</option>
            <?php if (isset($groups)) foreach($groups as $g): ?>
              <option value="<?= htmlspecialchars($g['id']) ?>" <?= (isset($userGroup) && $userGroup == $g['id']) ? 'selected' : '' ?>><?= htmlspecialchars($g['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <a href="/auth/groupCreate" style="margin-left:10px;">Crear nuevo grupo</a>
        </td>
      </tr>
      <tr>
        <td valign="top"><label>Permisos individuales:</label></td>
        <td>
          <fieldset style="border:1px solid #ccc; padding:10px; max-width:400px; margin:0;">
            <legend>Selecciona permisos</legend>
            <?php if (isset($permissions)) foreach($permissions as $p): ?>
              <label style="display:inline-block; width:220px;">
                <input type="checkbox" name="permissions[]" value="<?= htmlspecialchars($p['id']) ?>" <?= (isset($userPerms) && in_array($p['id'], $userPerms)) ? 'checked' : '' ?>>
                <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['codename']) ?>)
              </label>
            <?php endforeach; ?>
          </fieldset>
        </td>
      </tr>
    </table>
  </fieldset>

  <!-- Estado avanzado -->
  <fieldset style="margin-top:15px;">
    <legend>Opciones avanzadas</legend>
    <label><input type="checkbox" name="is_staff" value="1" <?= (isset($user) && $user['is_staff']) ? 'checked' : '' ?>> Es staff</label>
    <label><input type="checkbox" name="is_active" value="1" <?= (!isset($user) || $user['is_active']) ? 'checked' : '' ?>> Activo</label>
    <label><input type="checkbox" name="is_superuser" value="1" <?= (isset($user) && $user['is_superuser']) ? 'checked' : '' ?>> Superusuario</label>
  </fieldset>

  <button type="submit"><?= isset($user) ? 'Actualizar' : 'Registrar' ?></button>
</form>
<p><a href="/auth/login">Volver al login</a></p>
</body>
</html>
