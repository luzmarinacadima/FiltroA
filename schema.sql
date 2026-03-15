-- =================================================================
-- Esquema para la base de datos de la arquitectura Pipes and Filters
-- =================================================================
--
-- Instrucciones:
-- 1. Conéctate a tu servidor PostgreSQL.
-- 2. Crea la base de datos si aún no existe:
--    CREATE DATABASE pipes_and_filters_db;
-- 3. Conéctate a la base de datos 'pipes_and_filters_db'.
-- 4. Ejecuta el contenido de este script.

-- Tabla: auditoria_filtros
-- Propósito: Almacena un registro de auditoría cada vez que un filtro
-- procesa un conjunto de datos.
CREATE TABLE IF NOT EXISTS auditoria_filtros (
    -- ID único para cada registro de auditoría.
    id SERIAL PRIMARY KEY,

    -- Fecha y hora en que se ejecutó el filtro.
    fecha TIMESTAMP NOT NULL,

    -- Nombre del filtro que se ejecutó (ej. 'Filtro_Pares').
    nombre_filtro VARCHAR(50) NOT NULL,

    -- Cantidad de elementos que recibió el filtro en su entrada.
    datos_procesados INT NOT NULL
);

-- Mensaje de confirmación (opcional, para la consola psql)
-- \echo "Tabla 'auditoria_filtros' creada o ya existente."

-- Ejemplo de cómo se vería una inserción (esto lo hace el script PHP automáticamente):
-- INSERT INTO auditoria_filtros (fecha, nombre_filtro, datos_procesados)
-- VALUES ('2024-01-01 12:30:00', 'Filtro_Pares', 10);
