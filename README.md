# AsistenciaPHP - Documentación del Proyecto

## Resumen
Sistema de registro y gestión de usuarios para un colegio, desarrollado en PHP con arquitectura MVC. Permite registrar administradores, docentes, encargados y estudiantes, gestionando direcciones, teléfonos, foto de perfil y descripción.

## Estructura de Carpetas
```
app/
  config/
    database.php
  controllers/
    AuthController.php
    DashboardController.php
    HomeController.php
  core/
    Controller.php
    Model.php
    View.php
  models/
    AuthUser.php
    Administrador.php
    Docente.php
    Encargado.php
    Estudiante.php
    EstudianteEncargado.php
  views/
    auth/
      register_user.php
      login.php
      group_create.php
      group_permissions.php
    dashboard/
      index.php
public/
  index.php
  .htaccess
uploads/
  perfiles/
    (fotos de perfil y sus versiones)
schema.sql
colegio_db.sql
```

## Flujo de Registro de Usuario
- El usuario accede al formulario de registro (`register_user.php`).
- Selecciona el tipo de usuario (administrador, docente, encargado, estudiante).
- Para estudiantes, puede subir foto de perfil y descripción.
- El controlador (`AuthController.php`) procesa el registro:
  - Valida contraseñas y datos.
  - Inserta el usuario en `auth_user`.
  - Inserta direcciones y teléfonos si se proporcionan.
  - Inserta datos específicos en la tabla correspondiente según el tipo.
  - Para estudiantes, genera versiones de la foto de perfil y guarda las rutas.

## Ejemplo de Registro de Estudiante
```php
// En AuthController.php
if ($tipo === 'estudiante') {
    // Manejo de foto de perfil y versiones
    // ...código para guardar foto y versiones...
    $estModel = $this->loadModel('Estudiante');
    $estModel->register([
        'user_ptr_id' => $userId,
        'foto_perfil' => $foto,
        'foto_perfil_small' => $foto_small,
        'foto_perfil_medium' => $foto_medium,
        'foto_perfil_large' => $foto_large,
        'descripcion' => $descripcion
    ]);
}
```

## Ejemplo de Modelo Estudiante
```php
public function register($data) {
    $stmt = $this->db->prepare("INSERT INTO estudiante (user_ptr_id, foto_perfil, foto_perfil_small, foto_perfil_medium, foto_perfil_large, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['user_ptr_id'],
        $data['foto_perfil'],
        $data['foto_perfil_small'],
        $data['foto_perfil_medium'],
        $data['foto_perfil_large'],
        $data['descripcion']
    ]);
}
```

## Notas y Buenas Prácticas
- Las fotos de perfil se almacenan en `/uploads/perfiles/` y se generan versiones para distintos tamaños.
- Los campos sensibles pueden mantenerse en el proyecto durante el desarrollo, pero se recomienda usar `.gitignore` en producción.
- El sistema está listo para ampliarse con nuevos módulos y funcionalidades.

## Diagramas UML

A continuación están los diagramas UML principales del sistema. Los archivos SVG se encuentran en `docs/uml/`.

### Diagrama de Clases - Modelos
![Diagrama de Clases Modelos](docs/uml/modelos.svg)

### Diagrama de Clases - Controlador
![Diagrama de Clases Controlador](docs/uml/controlador.svg)

### Diagrama de Flujo - Registro de Usuario
![Diagrama de Flujo Registro](docs/uml/flujo_registro.svg)

## Cómo convertir este archivo a PDF
1. Abre `README.md` en VS Code.
2. Instala la extensión "Markdown PDF".
3. Haz clic derecho y selecciona "Markdown PDF: Export (pdf)".

O usa Pandoc:
```sh
pandoc README.md -o proyecto.pdf
```

---

Si necesitas más ejemplos, diagramas o documentación técnica, ¡pídelo!
