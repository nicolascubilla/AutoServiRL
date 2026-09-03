<?php
/*
 * ============================================
 *  BACKUP AUTOMÁTICO DE LA BASE DE DATOS
 * ============================================
 *  Genera un respaldo (.sql) de la base de datos
 *  PostgreSQL en la carpeta /backups y conserva
 *  las últimas N copias (por defecto 10).
 *
 *  Uso desde consola:
 *      php backup.php
 *
 *  Para automatizar, programá con el Planificador
 *  de tareas de Windows:  "C:\xampp\php\php.exe"
 *  con argumento la ruta absoluta de este archivo.
 *
 *  Restaurar un respaldo:
 *      psql -U postgres -d AutoserviRL -f backups\backup_XXXX.sql
 * ============================================
 */

$proyecto = __DIR__;

/*
 * Credenciales de la base de datos.
 * Se cargan desde config/database.php si existe,
 * así no hay que repetirlas aquí.
 */
$host   = 'localhost';
$port   = 5432;
$dbname = 'AutoserviRL';
$user   = 'postgres';
$pass   = '';

if (file_exists($proyecto . '/config/database.php')) {
    include $proyecto . '/config/database.php';
}

/*
 * Localizar pg_dump.exe en rutas comunes.
 */
$candidatos = [
    'C:\\Program Files\\PostgreSQL\\18\\bin\\pg_dump.exe',
    'C:\\Program Files\\PostgreSQL\\17\\bin\\pg_dump.exe',
    'C:\\Program Files\\PostgreSQL\\16\\bin\\pg_dump.exe',
    'C:\\Program Files\\PostgreSQL\\15\\bin\\pg_dump.exe',
    'C:\\xampp\\pgsql\\bin\\pg_dump.exe',
];
$pgdump = null;
foreach ($candidatos as $c) {
    if (file_exists($c)) {
        $pgdump = $c;
        break;
    }
}
if (!$pgdump) {
    $salida = shell_exec('where pg_dump 2>NUL');
    if (is_string($salida) && trim($salida) !== '') {
        $pgdump = trim(explode("\n", $salida)[0]);
    }
}
if (!$pgdump) {
    fwrite(STDERR, "ERROR: no se encontró pg_dump.exe. Verificá la instalación de PostgreSQL.\n");
    exit(1);
}

/*
 * Carpeta de backups.
 */
$dir = $proyecto . '/backups';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

/*
 * Generar el volcado con un sello de fecha/hora.
 */
$nombre = 'backup_' . date('Ymd_His') . '.sql';
$out    = $dir . '\\' . $nombre;

putenv('PGPASSWORD=' . $pass);
$cmd = '"' . $pgdump . '"'
     . ' -h ' . escapeshellarg($host)
     . ' -p ' . (int) ($port ?? 5432)
     . ' -U ' . escapeshellarg($user)
     . ' -d ' . escapeshellarg($dbname)
     . ' --clean --if-exists'
     . ' -f ' . escapeshellarg($out);
exec($cmd . ' 2>&1', $salida, $codigo);
putenv('PGPASSWORD');

if ($codigo !== 0 || !file_exists($out)) {
    fwrite(STDERR, "ERROR al generar el backup:\n" . implode("\n", $salida) . "\n");
    exit(1);
}

echo 'Backup creado: ' . $out
   . ' (' . number_format(filesize($out)) . ' bytes)' . "\n";

/*
 * Retención: conservar solo las últimas N copias.
 */
$retener = 10;
$archivos = glob($dir . '/backup_*.sql');
usort($archivos, function ($a, $b) {
    return filemtime($b) - filemtime($a);
});
while (count($archivos) > $retener) {
    $viejo = array_pop($archivos);
    @unlink($viejo);
    echo 'Eliminado backup antiguo: ' . $viejo . "\n";
}

echo "Backup finalizado correctamente.\n";
