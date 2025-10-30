# Listado de Usuarios Drupal (Prueba Técnica)

Este proyecto consiste en el desarrollo de una prueba técnica cuyo objetivo es crear un sitio de Drupal que incluya un módulo personalizado encargado de mostrar un listado paginado de usuarios.
Como requisito principal, toda la funcionalidad debe implementarse mediante programación, sin utilizar Views.

El listado de usuarios debe mostrar la siguiente información: nombre de usuario, nombre, primer apellido, segundo apellido y correo electrónico.
Además, en la parte superior del listado se debe incorporar un formulario de búsqueda que permita filtrar los resultados por nombre, apellidos y correo electrónico.

## Repositorio

- Git: `https://github.com/alvmarru/listado-usuarios-drupal.git`

## Requisitos

- Docker + Docker Compose
- Docker (proveedor en ejecución): Docker Desktop (macOS/Windows) o Colima/Rancher Desktop
- [DDEV](https://ddev.readthedocs.io/)

## Tecnologías

- Drupal 11
- PHP 8.3
- DDEV para entorno local

## Módulo clave

- Módulo custom: `listado_usuarios`
  - Ruta de prueba: `/listado-usuarios`
  - Filtros: nombre, apellidos, correo
  - Tabla: nombre de usuario, nombre, apellido1, apellido2, correo
  - AJAX: búsqueda y paginación sin recarga
  - Servicio: simula POST a un API y devuelve JSON con usuarios de ejemplo

## Estructura relevante

- `web/modules/custom/listado_usuarios/` — Código del módulo
- `BBDD/database.sql.gz` — Volcado comprimido de la base de datos

---

## Instalación rápida (DDEV)

1. Clonar el repositorio

```bash
git clone https://github.com/alvmarru/listado-usuarios-drupal.git
cd listado-usuarios-drupal
```

2. Arrancar DDEV

```bash
ddev start
```

3. Instalar dependencias PHP con Composer (dentro de DDEV)

```bash
ddev composer install
```

4. Importar la base de datos incluida

```bash
ddev import-db --src=./BBDD/database.sql.gz
```

5. Limpiar cachés (recomendado)

```bash
ddev drush cr
```

6. Acceder a la aplicación

- URL principal: mostrada por `ddev start` (por ejemplo: `https://listado-usuarios-drupal.ddev.site`)
- Página del módulo: `https://listado-usuarios-drupal.ddev.site/listado-usuarios`

> Nota: Al instalar el módulo, la portada del sitio se configura en `/listado-usuarios`.

## Instalación sin DDEV (alternativa)

Requisitos:

- PHP 8.3, Composer
- MariaDB/MySQL (por ejemplo, MariaDB 10.11)
- Nginx o Apache (docroot en `web/` y rewrites/clean URLs habilitados)

Pasos:

1. Clonar e instalar dependencias

```bash
git clone https://github.com/alvmarru/listado-usuarios-drupal.git
cd listado-usuarios-drupal
composer install
```

2. Base de datos (crear e importar dump)

```bash
# Crea la base de datos si no existe
mysql -u <USER> -p -h <HOST> -e "CREATE DATABASE IF NOT EXISTS database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Importa el volcado incluido (comprimido)
gzip -dc BBDD/database.sql.gz | mysql -u <USER> -p -h <HOST> database
```

3. Configuración de Drupal

```bash
cp web/sites/default/default.settings.php web/sites/default/settings.php
mkdir -p web/sites/default/files && chmod -R 775 web/sites/default/files
# Edita web/sites/default/settings.php y define las credenciales:
# $databases['default']['default'] = [
#   'driver' => 'mysql',
#   'database' => 'database',
#   'username' => '<USER>',
#   'password' => '<PASS>',
#   'host' => '<HOST>',
#   'port' => '3306',
#   'prefix' => '',
#   'collation' => 'utf8mb4_general_ci',
# ];
# Añade trusted_host_patterns para tu dominio/host.
```

4. Servidor web

- Configura tu vhost/server block apuntando al docroot `.../listado-usuarios-drupal/web`.
- Habilita las reglas de rewrite (clean URLs) en Apache/Nginx.

5. Probar

- Con el dump importado: accede a `/listado-usuarios`.
- Instalación limpia: habilita el módulo `listado_usuarios` desde UI (Extensiones) o con Drush:

```bash
drush en listado_usuarios -y && drush cr
```
