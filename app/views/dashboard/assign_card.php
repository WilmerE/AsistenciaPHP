<?php
// app/views/dashboard/assign_card.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Asignar tarjeta</title>
</head>
<body>
  <h1>Asignar tarjeta a usuario</h1>
  <?php if (!empty($user)): ?>
    <p>Usuario seleccionado: <strong><?php echo htmlspecialchars($user['username'] ?? ($user['email'] ?? '')); ?> (ID <?php echo $user['id']; ?>)</strong></p>
  <?php else: ?>
    <p>Selecciona un usuario por ID</p>
  <?php endif; ?>

  <form method="post" action="/dashboard/assignCard" id="assignForm">
    <label>UID de la tarjeta<br>
      <input type="text" name="uid" id="uidField" required>
      <button type="button" id="lastScanBtn">Usar última lectura</button>
    </label>
    <br>
    <label>User ID / Buscar usuario<br>
      <input type="number" name="user_ptr_id" id="userIdField" value="<?php echo !empty($user) ? $user['id'] : ''; ?>" required>
      <input type="text" id="userSearch" placeholder="Buscar por nombre o email">
      <div id="searchResults" style="border:1px solid #ccc; display:none; max-height:200px; overflow:auto;"></div>
    </label>
    <br>
    <label>Nota (opcional)<br>
      <input type="text" name="note">
    </label>
    <br>
    <label>Forzar reasignación si ya asignada
      <input type="checkbox" name="force" value="1">
    </label>
    <br>
    <button type="submit">Asignar tarjeta</button>
  </form>

  <p><a href="/dashboard/users">Volver a usuarios</a></p>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const userSearch = document.getElementById('userSearch');
  const results = document.getElementById('searchResults');
  const userIdField = document.getElementById('userIdField');
  const uidField = document.getElementById('uidField');
  const lastScanBtn = document.getElementById('lastScanBtn');

  let timer = null;
  userSearch.addEventListener('input', function(){
    clearTimeout(timer);
    const q = this.value.trim();
    if (!q) { results.style.display='none'; return; }
    timer = setTimeout(()=>{
      fetch('/?url=dashboard/searchUserAjax&q=' + encodeURIComponent(q))
        .then(r=>r.json()).then(data=>{
          results.innerHTML = '';
          if (!data || data.length===0) { results.style.display='none'; return; }
          data.forEach(u=>{
            const el = document.createElement('div');
            el.textContent = u.first_name + ' ' + u.last_name + ' (' + (u.email||u.username) + ') [id:' + u.id + ']';
            el.style.padding='6px'; el.style.cursor='pointer';
            el.addEventListener('click', ()=>{ userIdField.value = u.id; results.style.display='none'; userSearch.value=''; });
            results.appendChild(el);
          });
          results.style.display='block';
        }).catch(e=>{ console.error(e); results.style.display='none'; });
    }, 250);
  });

  lastScanBtn.addEventListener('click', function(){
    fetch('/?url=dashboard/lastScansAjax')
      .then(r=>r.json()).then(data=>{
        if (!data || data.length===0) return alert('No hay lecturas recientes');
        uidField.value = data[0].uid;
      }).catch(e=>{ console.error(e); alert('Error al obtener lecturas'); });
  });

  // Intercept form submit to handle already_assigned responses and optionally force reassignment
  const assignForm = document.getElementById('assignForm');
  assignForm.addEventListener('submit', function(e){
    e.preventDefault();
    submitAssign(false);
  });

  async function submitAssign(force) {
    const uid = uidField.value.trim();
    const user_ptr_id = document.getElementById('userIdField').value;
    const note = document.querySelector('input[name="note"]').value || '';
    if (!uid || !user_ptr_id) return alert('UID y User ID son requeridos');
    try {
      const params = new URLSearchParams();
      params.append('uid', uid);
      params.append('user_ptr_id', user_ptr_id);
      params.append('note', note);
      if (force) params.append('force', '1');
      const resp = await fetch('/?url=dashboard/assignCard', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: params.toString() });
      const data = await resp.json();
      if (data.ok) {
        alert('Tarjeta asignada correctamente');
        return;
      }
      if (data.error === 'already_assigned') {
        if (String(data.assigned_to) === String(user_ptr_id)) {
          alert('La tarjeta ya está asignada a este usuario');
          return;
        }
        const ok = confirm('La tarjeta ya está asignada al usuario con id ' + data.assigned_to + '.\n¿Desea forzar la reasignación?');
        if (ok) return submitAssign(true);
        return;
      }
      alert('Error en la asignación: ' + (data.error || 'desconocido'));
    } catch (err) {
      console.error(err);
      alert('Error de red al asignar la tarjeta');
    }
  }
});
</script>
</body>
</html>
