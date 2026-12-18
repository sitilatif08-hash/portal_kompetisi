
<?php
echo "<h3>LOKASI FOLDER YANG DIBACA XAMPP</h3>";
echo __DIR__;

echo "<h3>DAFTAR FILE</h3>";

foreach (scandir(__DIR__) as $file) {
    echo htmlspecialchars($file) . "<br>";
}

echo "<h3>CEK FILE FORM</h3>";

$target = __DIR__ . "/form_pengumuman.php";

if (file_exists($target)) {
    echo "FILE DITEMUKAN!";
} else {
    echo "FILE TIDAK DITEMUKAN!";
}
?>
