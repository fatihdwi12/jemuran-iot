<?php
// Koneksi ke database SQLite3
$databaseFile = 'esp_data.db';

try {
    $db = new SQLite3($databaseFile);

    // Ambil 10 data terakhir dari tabel sensor_data
    $query = "SELECT * FROM sensor_data ORDER BY timestamp DESC LIMIT 10";
    $result = $db->query($query);

    $sensorData = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $sensorData[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'data' => array_reverse($sensorData) // Membalik urutan agar terbaru berada di akhir
    ]);
} catch (Exception $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
