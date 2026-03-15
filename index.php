<?php
/**
 * Filtro A: Elimina los números impares de una lista.
 *
 * Este script implementa el "Filtro A" de una arquitectura de Pipes and Filters.
 * - Lee una cadena de números separados por comas desde STDIN.
 * - Elimina los números impares.
 * - Escribe los números pares resultantes en STDOUT.
 * - Registra la operación en una base de datos PostgreSQL.
 * - Maneja errores enviando mensajes a STDERR.
 */

// --- Configuración de la Base de Datos ---
// NOTA: En un entorno de producción, estos datos deberían gestionarse
// a través de variables de entorno o un sistema de configuración seguro.
$dbHost = 'localhost';
$dbPort = '5432';
$dbName = 'pipes_and_filters_db';
$dbUser = 'postgres';
$dbPass = 'aguavita';
$filterName = 'Filtro_Pares';

/**
 * Establece una conexión con la base de datos PostgreSQL usando PDO.
 *
 * @param string $host
 * @param string $port
 * @param string $dbname
 * @param string $user
 * @param string $password
 * @return PDO|null
 */
function connectToDatabase(string $host, string $port, string $dbname, string $user, string $password): ?PDO
{
    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
    try {
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Si la conexión falla, envía el error a STDERR y termina.
        file_put_contents('php://stderr', "Error de conexión a la base de datos: " . $e->getMessage() . PHP_EOL);
        return null;
    }
}

/**
 * Inserta un registro de auditoría en la base de datos.
 *
 * @param PDO $pdo
 * @param string $filterName
 * @param int $processedCount
 * @return void
 */
function logToDatabase(PDO $pdo, string $filterName, int $processedCount): void
{
    $sql = "INSERT INTO auditoria_filtros (fecha, nombre_filtro, datos_procesados) VALUES (:fecha, :nombre_filtro, :datos_procesados)";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fecha' => date('Y-m-d H:i:s'),
            ':nombre_filtro' => $filterName,
            ':datos_procesados' => $processedCount,
        ]);
    } catch (PDOException $e) {
        // Si la inserción falla, informa por STDERR.
        file_put_contents('php://stderr', "Error al registrar en la auditoría: " . $e->getMessage() . PHP_EOL);
    }
}

// --- Lógica Principal del Filtro ---

// 1. Interfaz de Entrada (Input Port): Lee desde STDIN.
$inputData = file_get_contents('php://stdin');

if ($inputData === false || trim($inputData) === '') {
    file_put_contents('php://stderr', "Error: No se recibieron datos en la entrada estándar (STDIN)." . PHP_EOL);
    exit(1);
}

// 2. Lógica de Procesamiento
$stringNumbers = explode(',', $inputData);
$numbers = [];
$invalidItems = [];

foreach ($stringNumbers as $strNum) {
    $trimmedNum = trim($strNum);
    if (is_numeric($trimmedNum)) {
        $numbers[] = (int)$trimmedNum;
    } elseif ($trimmedNum !== '') {
        $invalidItems[] = $trimmedNum;
    }
}

// Manejo de Errores: Valida si hay datos no numéricos.
if (!empty($invalidItems)) {
    file_put_contents('php://stderr', "Error: La entrada contiene valores no numéricos: " . implode(', ', $invalidItems) . PHP_EOL);
    exit(1);
}

if (empty($numbers)) {
    file_put_contents('php://stderr', "Error: La entrada no contiene números válidos." . PHP_EOL);
    exit(1);
}

$initialCount = count($numbers);

// Filtra para mantener solo los números pares.
$evenNumbers = array_filter($numbers, function ($number) {
    return $number % 2 == 0;
});

// 3. Persistencia en PostgreSQL
$pdo = connectToDatabase($dbHost, $dbPort, $dbName, $dbUser, $dbPass);
if ($pdo) {
    logToDatabase($pdo, $filterName, $initialCount);
}

// 4. Interfaz de Salida (Output Port): Escribe en STDOUT.
// Prepara la salida para el siguiente pipe.
echo implode(',', $evenNumbers);

?>
