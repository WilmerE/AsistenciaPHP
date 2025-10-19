<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Listado de Usuarios</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    h1 { color: #333; }
    .group { margin-bottom: 30px; }
    .user-row { background:#fff; padding:10px; border-radius:6px; margin-bottom:6px; box-shadow:0 1px 2px rgba(0,0,0,0.05);} 
    .meta { color: #666; font-size: 13px; }
    .back { display:inline-block; margin-bottom:12px; padding:8px 12px; background:#ddd; color:#111; text-decoration:none; border-radius:6px; }
    .avatar { width:40px; height:40px; object-fit:cover; border-radius:50%; vertical-align:middle; margin-right:8px; }
  </style>
</head>
<body>
  <a class="back" href="/dashboard/index">&larr; Volver</a>
  <h1>Usuarios agrupados por rol</h1>

  <div style="display:flex;gap:12px;align-items:flex-start;">
    <?php foreach ($grouped as $gid => $group): ?>
      <div style="flex:1;min-width:220px;">
        <div style="background:#f7f7f7;padding:8px;border-radius:6px;margin-bottom:8px;">
          <strong><?= htmlspecialchars($group['name']) ?></strong>
          <span style="color:#666;font-size:13px;margin-left:6px;">(<?= count($group['users']) ?>)</span>
        </div>
        <input class="col-search" data-group="<?= htmlspecialchars($gid) ?>" placeholder="Buscar <?= htmlspecialchars($group['name']) ?>..." style="width:100%;padding:6px;margin-bottom:8px;">
        <div class="col-list" data-group="<?= htmlspecialchars($gid) ?>" style="max-height:72vh;overflow:auto;padding-right:6px;">
          <?php if (count($group['users']) === 0): ?>
            <div class="meta">No hay usuarios en este grupo.</div>
          <?php else: ?>
            <?php foreach ($group['users'] as $u): ?>
              <div class="user-row" data-name="<?= htmlspecialchars(strtolower($u['first_name'] . ' ' . $u['last_name'] . ' ' . $u['username'] . ' ' . $u['email'])) ?>">
                <img class="avatar" src="<?= htmlspecialchars($u['avatar'] ?? '/uploads/perfiles/no_profile.jpg') ?>" alt="avatar">
                <div style="display:inline-block;vertical-align:middle;max-width:100%;">
                  <strong><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></strong><br>
                  <div class="meta">Usuario: <?= htmlspecialchars($u['username']) ?> · Email: <?= htmlspecialchars($u['email']) ?></div>
                  <div style="margin-top:6px;"><a href="/dashboard/editUser?id=<?= urlencode($u['id']) ?>" class="btn" style="background:#28a745; padding:6px 10px; font-size:13px;">Editar</a></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    // Filtrado client-side por columna
    Array.from(document.querySelectorAll('.col-search')).forEach(function(inp){
      inp.addEventListener('input', function(){
        var q = (this.value || '').toLowerCase().trim();
        var group = this.getAttribute('data-group');
        var list = document.querySelector('.col-list[data-group="'+group+'"]');
        if (!list) return;
        Array.from(list.querySelectorAll('.user-row')).forEach(function(row){
          var name = row.getAttribute('data-name') || '';
          row.style.display = (q === '' || name.indexOf(q) !== -1) ? '' : 'none';
        });
      });
    });
  </script>

</body>
</html>