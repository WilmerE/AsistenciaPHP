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
  <?php
    // Determinar DPI actual (prioridad: admin, docente, encargado)
    $currentDpi = '';
    $dpiSource = null;
    if ($roles['is_admin']) {
        $currentDpi = $adminModel->getDpi($user['id']);
        $dpiSource = 'Administrador';
    }
    if (empty($currentDpi) && $roles['is_docente']) {
        $currentDpi = $docModel->getDpi($user['id']);
        $dpiSource = 'Docente';
    }
    if (empty($currentDpi) && $roles['is_encargado']) {
        $currentDpi = $encModel->getDpi($user['id']);
        $dpiSource = 'Encargado';
    }
    // Obtener datos de estudiante si aplica
  $estData = $roles['is_estudiante'] ? $estModel->getByUserId($user['id']) : null;
  // avatar now centralized in auth_user
  $avatarPreview = $userModel->getAvatarPath($user['id']);
  ?>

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
      <label>DPI (<?= $dpiSource ?? 'N/A' ?>): <input type="text" name="dpi" value="<?= htmlspecialchars($currentDpi) ?>"></label>
      <small style="color:#666; display:block; margin-top:4px;">El DPI se obtiene de la tabla correspondiente al rol del colaborador (Administrador / Docente / Encargado). Puedes editarlo aquí.</small>
    <?php endif; ?>

    <?php if ($roles['is_estudiante']): ?>
      <?php if ($avatarPreview): ?>
        <div style="margin-bottom:8px;"><img src="<?= htmlspecialchars($avatarPreview) ?>" alt="avatar" style="width:80px;height:80px;border-radius:6px;object-fit:cover;border:1px solid #ccc;"></div>
      <?php endif; ?>
      <label>Foto de perfil: <input type="file" name="foto_perfil" accept="image/*"></label>
      <label>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="60"><?= htmlspecialchars($estData['descripcion'] ?? '') ?></textarea>
      </label>
    <?php endif; ?>

    <?php if ($roles['is_encargado']): ?>
      <fieldset style="margin-top:15px;">
        <legend>Estudiantes asignados</legend>
        <p style="color:#666;">Use la búsqueda para filtrar la lista, luego mueva estudiantes entre las columnas. Doble clic mueve rápidamente.</p>
        <label for="student-search">Buscar estudiante:</label>
        <input id="student-search" type="search" placeholder="Nombre, apellido o usuario" style="width:100%;max-width:720px;margin-bottom:8px;">
        <div style="display:flex;gap:12px;align-items:center;">
          <div style="flex:1;">
            <div style="font-weight:600;margin-bottom:6px;">Disponibles</div>
            <select id="availableStudents" multiple size="12" style="width:100%;min-width:320px;">
              <?php foreach ($students as $s): ?>
                <?php if (!in_array($s['id'], $assignedStudentIds)): ?>
                  <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name'] . ' (' . $s['username'] . ')') ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <div style="display:flex;flex-direction:column;gap:6px;justify-content:center;">
            <button type="button" id="addBtn" class="btn">Agregar →</button>
            <button type="button" id="addAllBtn" class="btn">Agregar todo →</button>
            <button type="button" id="removeBtn" class="btn">← Quitar</button>
            <button type="button" id="removeAllBtn" class="btn">← Quitar todo</button>
          </div>
          <div style="flex:1;">
            <div style="font-weight:600;margin-bottom:6px;">Asignados</div>
            <select id="assignedStudents" name="students[]" multiple size="12" style="width:100%;min-width:320px;">
              <?php foreach ($students as $s): ?>
                <?php if (in_array($s['id'], $assignedStudentIds)): ?>
                  <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name'] . ' (' . $s['username'] . ')') ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <p style="color:#666;margin-top:6px;">Los cambios se guardan al presionar <strong>Guardar cambios</strong>.</p>

        <script>
          (function(){
            var search = document.getElementById('student-search');
            var avail = document.getElementById('availableStudents');
            var assigned = document.getElementById('assignedStudents');
            var addBtn = document.getElementById('addBtn');
            var removeBtn = document.getElementById('removeBtn');
            var addAllBtn = document.getElementById('addAllBtn');
            var removeAllBtn = document.getElementById('removeAllBtn');

            function moveSelected(from, to) {
              var opts = Array.from(from.options).filter(function(o){ return o.selected; });
              opts.forEach(function(o){
                from.remove(o.index);
                to.appendChild(o);
                o.selected = false;
              });
            }
            function moveAll(from, to) {
              var opts = Array.from(from.options);
              opts.forEach(function(o){
                from.remove(o.index);
                to.appendChild(o);
                o.selected = false;
              });
            }

            addBtn.addEventListener('click', function(){ moveSelected(avail, assigned); });
            removeBtn.addEventListener('click', function(){ moveSelected(assigned, avail); });
            addAllBtn.addEventListener('click', function(){ moveAll(avail, assigned); });
            removeAllBtn.addEventListener('click', function(){ moveAll(assigned, avail); });

            // Doble clic to move
            avail.addEventListener('dblclick', function(){ moveSelected(avail, assigned); });
            assigned.addEventListener('dblclick', function(){ moveSelected(assigned, avail); });

            // Build an in-memory list of available students (id + label)
            // normalize function: remove diacritics and to lower
            function normalizeText(s){
              return String(s || '').normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();
            }

            var allAvailable = Array.from(avail.options).map(function(o){ return { id: o.value, label: o.textContent || o.innerText, norm: normalizeText(o.textContent || o.innerText) }; });

            function renderAvailable(filter) {
              filter = normalizeText(filter || '');
              // compute assigned ids to exclude
              var assignedIds = new Set(Array.from(assigned.options).map(function(o){ return String(o.value); }));
              // clear
              avail.innerHTML = '';
              allAvailable.forEach(function(item){
                if (assignedIds.has(String(item.id))) return; // skip assigned
                if (filter && item.norm.indexOf(filter) === -1) return; // filter-out using normalized text
                var opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.label;
                avail.appendChild(opt);
              });
            }

            // Real-time search: re-render available list on each input
            search.addEventListener('input', function(){
              renderAvailable(this.value);
            });

            // On form submit, ensure all assigned options are selected so they are submitted
            var form = document.querySelector('form');
            if (form) {
              form.addEventListener('submit', function(){
                Array.from(assigned.options).forEach(function(o){ o.selected = true; });
              });
            }
          })();
        </script>
      </fieldset>
    <?php endif; ?>

    <!-- Direcciones -->
    <fieldset style="margin-top:15px;">
      <legend>Direcciones</legend>
      <div id="direcciones-container">
        <?php if (!empty($direcciones)): ?>
          <?php foreach ($direcciones as $dir): ?>
            <div class="inline-group">
              <select name="tipo_direccion[]">
                <option value="C" <?= $dir['tipo_direccion']=='C' ? 'selected' : '' ?>>Casa</option>
                <option value="T" <?= $dir['tipo_direccion']=='T' ? 'selected' : '' ?>>Trabajo</option>
                <option value="O" <?= $dir['tipo_direccion']=='O' ? 'selected' : '' ?>>Otro</option>
              </select>
              <input type="text" name="direccion[]" placeholder="Dirección" value="<?= htmlspecialchars($dir['direccion']) ?>">
              <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="inline-group">
            <select name="tipo_direccion[]">
              <option value="C">Casa</option>
              <option value="T">Trabajo</option>
              <option value="O">Otro</option>
            </select>
            <input type="text" name="direccion[]" placeholder="Dirección">
            <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
          </div>
        <?php endif; ?>
      </div>
      <button type="button" class="btn" onclick="addDireccion()">Agregar dirección</button>
    </fieldset>

    <!-- Teléfonos -->
    <fieldset style="margin-top:15px;">
      <legend>Teléfonos</legend>
      <div id="telefonos-container">
        <?php if (!empty($telefonos)): ?>
          <?php foreach ($telefonos as $tel): ?>
            <div class="inline-group">
              <select name="tipo_telefono[]">
                <option value="C" <?= $tel['tipo_telefono']=='C' ? 'selected' : '' ?>>Casa</option>
                <option value="T" <?= $tel['tipo_telefono']=='T' ? 'selected' : '' ?>>Trabajo</option>
                <option value="O" <?= $tel['tipo_telefono']=='O' ? 'selected' : '' ?>>Otro</option>
              </select>
              <input type="text" name="telefono[]" placeholder="Número" value="<?= htmlspecialchars($tel['numero']) ?>">
              <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="inline-group">
            <select name="tipo_telefono[]">
              <option value="C">Casa</option>
              <option value="T">Trabajo</option>
              <option value="O">Otro</option>
            </select>
            <input type="text" name="telefono[]" placeholder="Número">
            <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
          </div>
        <?php endif; ?>
      </div>
      <button type="button" class="btn" onclick="addTelefono()">Agregar teléfono</button>
    </fieldset>

    <script>
      function addDireccion() {
        var container = document.getElementById('direcciones-container');
        var div = document.createElement('div');
        div.className = 'inline-group';
        div.innerHTML = `
          <select name="tipo_direccion[]">
            <option value="C">Casa</option>
            <option value="T">Trabajo</option>
            <option value="O">Otro</option>
          </select>
          <input type="text" name="direccion[]" placeholder="Dirección">
          <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
        `;
        container.appendChild(div);
      }
      function addTelefono() {
        var container = document.getElementById('telefonos-container');
        var div = document.createElement('div');
        div.className = 'inline-group';
        div.innerHTML = `
          <select name="tipo_telefono[]">
            <option value="C">Casa</option>
            <option value="T">Trabajo</option>
            <option value="O">Otro</option>
          </select>
          <input type="text" name="telefono[]" placeholder="Número">
          <button type="button" onclick="this.parentNode.remove();">Eliminar</button>
        `;
        container.appendChild(div);
      }
    </script>

    <label><input type="checkbox" name="is_staff" <?= $user['is_staff'] ? 'checked' : '' ?>> Es staff</label>
    <label><input type="checkbox" name="is_active" <?= $user['is_active'] ? 'checked' : '' ?>> Activo</label>
    <label><input type="checkbox" name="is_superuser" <?= $user['is_superuser'] ? 'checked' : '' ?>> Superusuario</label>

    <button type="submit" class="btn">Guardar cambios</button>
  </form>

</body>
</html>