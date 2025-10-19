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

  <?php foreach ($grouped as $gid => $group): ?>
    <div class="group">
      <h2><?= htmlspecialchars($group['name']) ?> (<?= count($group['users']) ?>)</h2>
      <?php if (count($group['users']) === 0): ?>
        <p class="meta">No hay usuarios en este grupo.</p>
      <?php else: ?>
        <?php foreach ($group['users'] as $u): ?>
          <div class="user-row">
            <img class="avatar" src="<?= htmlspecialchars($u['avatar'] ?? '/uploads/perfiles/no_profile.jpg') ?>" alt="avatar">
            <strong><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></strong>
            <div class="meta">Usuario: <?= htmlspecialchars($u['username']) ?> · Email: <?= htmlspecialchars($u['email']) ?></div>
            <div style="margin-top:6px;"><a href="/dashboard/editUser?id=<?= urlencode($u['id']) ?>" class="btn" style="background:#28a745; padding:6px 10px; font-size:13px;">Editar</a></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

</body>
</html>