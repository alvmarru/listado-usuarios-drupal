# Módulo Listado de Usuarios

Este módulo cumple con la prueba técnica solicitada implementando un listado paginado de usuarios con búsqueda mediante programación y sin utilizar Views.

## ¿Qué hace este módulo?

El módulo crea una página en `/listado-usuarios` donde puedes ver un listado de usuarios paginado. En la parte superior hay un formulario de búsqueda con tres campos (nombre, apellidos y correo electrónico) que permite filtrar los resultados. La tabla muestra 5 usuarios por página con sus datos: nombre de usuario, nombre completo, apellido1, apellido2 y correo electrónico.

Cuando se hace click en "Buscar" o se cambia de página (presionando a uno de los botones de paginación), todo se actualiza mediante AJAX sin recargar la página completa.

## ¿Cómo obtiene los datos?

Como el API real no está disponible, implementé una simulación. El servicio `UserApiClient` simula que hace una llamada POST (como si fuera una petición HTTP real) y devuelve un JSON con la estructura que se pidió en la prueba técnica. Genera 25 usuarios de ejemplo (desde `admin` hasta `admin25`) para que haya suficientes datos y se pueda probar bien la paginación.

La estructura del JSON que se devuelve es exactamente la que se especificó en el documento de la prueba:

```json
{
  "usuarios": [
    {
      "id": 1,
      "email": "admin@yopmail.com",
      "name": "admin",
      "surname1": "admin",
      "surname2": "admin"
    }
  ]
}
```
