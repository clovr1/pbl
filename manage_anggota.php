<?php
require 'config.php';

$db = connect_db();
if (!$db) {
    echo json_encode(["error" => "Tidak dapat terhubung ke database."]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST': // Menambah anggota baru
        $nama = $input['nama'];
        $peran = $input['peran'];
        $deskripsi = $input['deskripsi'];

        $query = "INSERT INTO anggota (nama, peran, deskripsi) VALUES ($1, $2, $3)";
        $result = pg_prepare($db, "add_query", $query);
        $result = pg_execute($db, "add_query", array($nama, $peran, $deskripsi));

        if ($result) {
            echo json_encode(["success" => "Anggota berhasil ditambahkan."]);
        } else {
            echo json_encode(["error" => "Gagal menambahkan anggota."]);
        }
        break;

    case 'PUT': // Memperbarui anggota
        $id = $input['id'];
        $nama = $input['nama'];
        $peran = $input['peran'];
        $deskripsi = $input['deskripsi'];

        $query = "UPDATE anggota SET nama = $1, peran = $2, deskripsi = $3 WHERE id = $4";
        pg_prepare($db, "update_query", $query);
        pg_execute($db, "update_query", array($nama, $peran, $deskripsi, $id));
        echo json_encode(["success" => "Anggota berhasil diperbarui."]);
        break;

    case 'DELETE': // Menghapus anggota
        $id = $input['id'];
        $query = "DELETE FROM anggota WHERE id = $1";
        pg_prepare($db, "delete_query", $query);
        pg_execute($db, "delete_query", array($id));
        echo json_encode(["success" => "Anggota berhasil dihapus."]);
        break;
}

pg_close($db);
?>