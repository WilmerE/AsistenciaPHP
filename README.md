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
- Para estudiantes, puede subir foto de perfil y descripción. Las imágenes (avatar y sus versiones) se almacenan ahora en la tabla `auth_user` en los campos `avatar`, `avatar_small`, `avatar_medium`, `avatar_large`.
- El controlador (`AuthController.php`) procesa el registro:
  - Valida contraseñas y datos.
  - Inserta el usuario en `auth_user`.
  - Inserta direcciones y teléfonos si se proporcionan.
  - Inserta datos específicos en la tabla correspondiente según el tipo.
  - Para estudiantes, genera versiones de la foto de perfil y guarda las rutas.

## Ejemplo de Registro de Estudiante
```php
// En AuthController.php
// Ahora el flujo crea la fila en 'estudiante' con la descripción, y si se sube foto
// las versiones se generan y se escriben en la fila de 'auth_user' mediante
// AuthUser::updateAvatarForUser($userId, [...]).
```

## Ejemplo de Modelo Estudiante
```php
public function register($data) {
  // Ahora estudiante solo guarda descripcion (avatar en auth_user)
  $stmt = $this->db->prepare("INSERT INTO estudiante (user_ptr_id, descripcion) VALUES (?, ?)");
  $stmt->execute([
    $data['user_ptr_id'],
    $data['descripcion'] ?? null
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
