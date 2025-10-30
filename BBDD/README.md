# BBDD (Proyecto con DDEV)

Este directorio contiene el export de la base de datos `database` del proyecto.

Archivo incluido en el repo: `database.sql.gz` (comprimido para reducir tamaño).

## Importar el dump con DDEV (recomendado)
```bash
ddev start
ddev import-db --src=./BBDD/database.sql.gz
```

## Generar/actualizar el dump con DDEV
```bash
ddev start
# Exportar directamente comprimido
ddev export-db --file=./BBDD/database.sql.gz
```

Notas:
- `ddev import-db` y `ddev export-db` detectan credenciales automáticamente.
- Si ya existe `database.sql.gz`, se sobrescribirá.

## Alternativas

### Drush (dentro del contenedor)
```bash
ddev drush sql-dump --result-file=/var/www/html/BBDD/database.sql.gz
```

### mysqldump (desde el contenedor)
```bash
ddev ssh
mysqldump -h 127.0.0.1 -u db -pdb --databases database \
  --single-transaction --quick --add-drop-database --default-character-set=utf8mb4 \
  | gzip > /var/www/html/BBDD/database.sql.gz
exit
```

## Verificación rápida
```bash
ls -lh ./BBDD/database.sql.gz
zcat ./BBDD/database.sql.gz | head -n 20
```
