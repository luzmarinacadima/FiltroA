# Arquitectura de Pipes and Filters - Filtro A (PHP)

Este proyecto implementa el "Filtro A" de un sistema basado en la arquitectura de **Pipes and Filters**. El filtro está escrito en PHP 8.x y su función es procesar una lista de números para conservar únicamente los pares.

## Requerimientos

- PHP 8.0 o superior.
- Extensión PDO para PostgreSQL (`pdo_pgsql`).
- Servidor de PostgreSQL en ejecución.

## Descripción del Filtro A

El `index.php` es un script autocontenido que realiza las siguientes acciones:

1.  **Interfaz de Entrada (Input Port)**: Lee una cadena de texto desde la entrada estándar (`STDIN`). Se espera que esta cadena contenga números separados por comas.
2.  **Lógica de Procesamiento**:
    - Convierte la cadena de entrada en un array de números.
    - Valida que todos los elementos sean numéricos. Si encuentra un valor no válido, envía un mensaje a `STDERR` y termina la ejecución.
    - Filtra el array para eliminar todos los números impares.
3.  **Persistencia**:
    - Se conecta a una base de datos PostgreSQL.
    - Inserta un registro en la tabla `auditoria_filtros` con la fecha, el nombre del filtro (`Filtro_Pares`) y la cantidad de números procesados en la entrada.
4.  **Interfaz de Salida (Output Port)**: Imprime los números pares resultantes en la salida estándar (`STDOUT`), separados por comas. Esto permite que la salida pueda ser "pipeada" a otro proceso.
5.  **Manejo de Errores**: Cualquier error (datos no válidos, fallo de conexión a la BD) se notifica a través de la salida de error estándar (`STDERR`) para no contaminar el flujo de datos principal.

## Configuración de la Base de Datos

El script requiere una base de datos y una tabla para la auditoría.

### 1. Crear la Base de Datos

Conéctate a tu servidor PostgreSQL y ejecuta:

```sql
CREATE DATABASE pipes_and_filters_db;
```

### 2. Crear la Tabla de Auditoría

Conéctate a la base de datos recién creada y ejecuta el siguiente comando SQL para crear la tabla `auditoria_filtros`. También puedes usar el archivo `schema.sql`.

```sql
CREATE TABLE auditoria_filtros (
    id SERIAL PRIMARY KEY,
    fecha TIMESTAMP NOT NULL,
    nombre_filtro VARCHAR(50) NOT NULL,
    datos_procesados INT NOT NULL
);
```

### 3. Configurar la Conexión

Dentro de `index.php`, ajusta las siguientes variables con tus credenciales de conexión:

```php
$dbHost = 'localhost';
$dbPort = '5432';
$dbName = 'pipes_and_filters_db';
$dbUser = 'tu_usuario';      // <-- Cambia esto
$dbPass = 'tu_contraseña'; // <-- Cambia esto
```

## Uso

El script está diseñado para ser ejecutado desde la línea de comandos y recibir datos a través de una tubería (`|`).

### Ejemplo Básico

```bash
# Envía una cadena de números al script.
# El script procesará "3,5,9,11,2", encontrará que solo "2" es par,
# y lo imprimirá en STDOUT.
echo "3,5,9,11,2" | php index.php
```

**Salida Esperada:**

```
2
```

Después de ejecutar el comando, la tabla `auditoria_filtros` contendrá un nuevo registro.

### Ejemplo con Múltiples Números Pares

```bash
echo "1,2,3,4,5,6,7,8" | php index.php
```

**Salida Esperada:**

```
2,4,6,8
```

### Ejemplo con Datos Inválidos

```bash
echo "1,2,texto,4" | php index.php
```

**Salida Esperada (en STDERR):**

```
Error: La entrada contiene valores no numéricos: texto
```

La salida principal (`STDOUT`) estará vacía.

## Independencia y Portabilidad

El script no depende de variables de entorno para su lógica central, lo que garantiza que funcione de la misma manera en diferentes sistemas (Linux, Windows, macOS) siempre que PHP esté instalado. Su diseño "pipeable" lo hace ideal para integrarse en cadenas de comandos más complejas, siguiendo el espíritu de la arquitectura de Pipes and Filters.
