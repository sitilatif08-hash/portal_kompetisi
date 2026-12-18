
<?php

$menu = [
    'pengumuman' => 'pengumuman.php',
    'form_pengumuman' => 'form-pengumuman.php',
    'dashboard' => 'dashboard.php'
];

if (isset($menu[$page])) {
    $file = __DIR__ . DIRECTORY_SEPARATOR . $menu[$page];

    if (file_exists($file)) {
        require_once $file;
    } else {
        die("FILE TIDAK DITEMUKAN: " . $file);
    }

} else {
    require_once __DIR__ . '/dashboard.php';
}

?>
