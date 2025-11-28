<?php
require 'config.php';

$db = connect_db();
if (!$db) {
    echo json_encode(["error" => "Tidak dapat terhubung ke database."]);
    exit;
}

$result = pg_query($db, "SELECT * FROM anggota ORDER BY CASE WHEN peran = 'Kepala Lab' THEN 1 WHEN peran = 'Peneliti' THEN 2 ELSE 3 END, id");

$anggota = pg_fetch_all($result);

echo json_encode($anggota ? $anggota : []);

pg_close($db);
?>