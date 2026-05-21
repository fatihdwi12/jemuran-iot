<?php
// Nama file database
$databaseFile = 'esp_data.db';

try {
    // Membuka atau membuat database SQLite3
    $db = new SQLite3($databaseFile);

    // Membuat tabel sensor_data untuk menyimpan data sensor
    $db->exec("
        CREATE TABLE IF NOT EXISTS sensor_data (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
            cahaya INTEGER NOT NULL,
            intensitas_air INTEGER NOT NULL,
            aksi_sensor TEXT NOT NULL
        )
    ");

    // Membuat tabel perintah untuk kontrol jemuran (hanya 1 record)
    $db->exec("
        CREATE TABLE IF NOT EXISTS perintah (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
            otomatis BOOLEAN NOT NULL,
            aksi INTEGER NOT NULL
        )
    ");

    // Menambahkan record default ke tabel perintah jika belum ada
    $result = $db->query("SELECT COUNT(*) as count FROM perintah");
    $count = $result->fetchArray(SQLITE3_ASSOC)['count'];
    if ($count == 0) {
        $db->exec("INSERT INTO perintah (otomatis, aksi) VALUES (1, -1)");
    }

    echo "Database and tables created successfully.";
} catch (Exception $e) {
    echo "Error creating database: " . $e->getMessage();
}
