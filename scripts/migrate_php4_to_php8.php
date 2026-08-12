<?php
// Script seguro de migración PHP4 -> PHP8 (acciones no destructivas)
// - Crea copias de seguridad *.bak antes de sobrescribir
// - Reemplaza short open tags '<?php ' por '<?php' (excluye '<?php' y '<?=')
// - Reemplaza $HTTP_* superglobals por $_* equivalents
// - Reemplaza isset($_SESSION['foo']) por isset($_SESSION['foo'])
// - Reemplaza simple preg_match('/^\s*$/', ) por preg_match('/^\s*$/',$var)

$root = __DIR__ . "/.."; // scripts/.. => repo root
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$changed = [];
$patterns = [
    // short open tag (avoid <?php and <?=)
    '/<\?(?!php|=)/i' => '<?php ',
    // HTTP_* superglobals
    '/\$_POST/' => '$_POST',
    '/\$_GET/' => '$_GET',
    '/\$_SERVER/' => '$_SERVER',
    '/\$_COOKIE/' => '$_COOKIE',
    '/\$_SESSION/' => '$_SESSION',
    '/\$_ENV/' => '$_ENV',
    // isset($_SESSION['name']) => isset($_SESSION['name'])
    '/session_is_registered\s*\(\s*"([A-Za-z0-9_]+)"\s*\)/' => 'isset($_SESSION[\'\1\'])',
    '/session_is_registered\s*\(\s*\'([A-Za-z0-9_]+)\'\s*\)/' => 'isset($_SESSION[\'\1\'])',
    // simple ereg to preg_match for common blank check
    '/ereg\s*\(\s*"\^\[ \]\*\$"\s*,\s*([^\)]+)\)/i' => "preg_match('/^\\s*$/', \1)",
];

foreach ($files as $file) {
    if (!$file->isFile()) continue;
    $path = $file->getPathname();
    if (!preg_match('/\.php$/i', $path)) continue;
    // skip vendor or binary
    $contents = file_get_contents($path);
    $new = $contents;
    foreach ($patterns as $from => $to) {
        $new = preg_replace($from, $to, $new);
    }
    if ($new !== $contents) {
        // backup
        copy($path, $path . '.bak');
        file_put_contents($path, $new);
        $changed[] = $path;
        echo "Patched: $path\n";
    }
}

echo "\nResumen: " . count($changed) . " archivos actualizados. Copias .bak creadas.\n";
if (count($changed) > 0) {
    echo "Archivos modificados:\n" . implode("\n", $changed) . "\n";
}

echo "Listo. Revisa los *.bak para verificar cambios y realizar pruebas.\n";

?>
