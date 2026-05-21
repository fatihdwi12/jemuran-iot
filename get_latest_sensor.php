<?php
// Koneksi ke database SQLite3
$databaseFile = 'esp_data.db';

try {
    $db = new SQLite3($databaseFile);

    // Ambil data sensor terkini
    $query = "SELECT * FROM sensor_data ORDER BY timestamp DESC LIMIT 1";
    $result = $db->query($query);
    $latestSensor = $result->fetchArray(SQLITE3_ASSOC);

    if ($latestSensor) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'data' => $latestSensor
        ]);
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'No sensor data found.'
        ]);
    }
} catch (Exception $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
