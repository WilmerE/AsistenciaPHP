<!doctype html>
<html>
<head><meta charset="utf-8"><title>Colaboradores</title></head>
<body>
<h1>Colaboradores</h1>
<p><a href="/colaborador/create">Nuevo colaborador</a></p>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Email</th><th>Acciones</th></tr>
  <?php foreach($colaboradores as $c): ?>
  <tr>
    <td><?=htmlspecialchars($c['id'])?></td>
    <td><?=htmlspecialchars($c['nombre'])?></td>
    <td><?=htmlspecialchars($c['apellido'])?></td>
    <td><?=htmlspecialchars($c['email'])?></td>
    <td>
      <a href="/colaborador/edit/<?= $c['id'] ?>">Editar</a> |
      <a href="/colaborador/delete/<?= $c['id'] ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>