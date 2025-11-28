<?php
// Mengatur header untuk output JSON
header("Content-Type: application/json; charset=UTF-8");

function connect_db() {
    // --- GANTI DENGAN KONFIGURASI DATABASE ANDA ---
    $host = 'localhost'; // atau alamat IP server PostgreSQL Anda
    $port = '5432';
    $dbname = 'nama_database_anda'; // Ganti dengan nama database Anda
    $user = 'postgres'; // Ganti dengan username Anda
    $password = 'password_anda'; // Ganti dengan password Anda
    // ---------------------------------------------

    $conn_str = "host={$host} port={$port} dbname={$dbname} user={$user} password={$password}";
    $db = pg_connect($conn_str);

    return $db;
}
?>