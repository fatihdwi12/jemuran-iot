<?php
$databaseFile = 'esp_data.db';

try {
    $db = new SQLite3($databaseFile);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() === JSON_ERROR_NONE && isset($data['cahaya'], $data['intensitas_air'], $data['aksi_sensor'])) {
            $stmt = $db->prepare("
                INSERT INTO sensor_data (cahaya, intensitas_air, aksi_sensor)
                VALUES (:cahaya, :intensitas_air, :aksi_sensor)
            ");
            $stmt->bindValue(':cahaya', $data['cahaya'], SQLITE3_INTEGER);
            $stmt->bindValue(':intensitas_air', $data['intensitas_air'], SQLITE3_INTEGER);
            $stmt->bindValue(':aksi_sensor', $data['aksi_sensor'], SQLITE3_TEXT);
            $stmt->execute();

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Data saved successfully.']);
        } else {
            header('Content-Type: application/json', true, 400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON or missing fields.']);
        }
    } else {
        header('Content-Type: application/json', true, 405);
        echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed.']);
    }
} catch (Exception $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
