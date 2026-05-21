<?php
$databaseFile = 'esp_data.db';

try {
    $db = new SQLite3($databaseFile);

    $query = "SELECT * FROM perintah LIMIT 1";
    $result = $db->query($query);
    $latestRecord = $result->fetchArray(SQLITE3_ASSOC);

    if ($latestRecord) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'data' => $latestRecord
        ]);
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'No record found in the table.'
        ]);
    }
} catch (Exception $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
