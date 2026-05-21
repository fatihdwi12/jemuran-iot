<?php
// Koneksi ke database SQLite3
$databaseFile = 'esp_data.db';
$db = new SQLite3($databaseFile);

// Pastikan tabel `perintah` ada
$db->exec("
    CREATE TABLE IF NOT EXISTS perintah (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
        otomatis BOOLEAN NOT NULL,
        aksi INTEGER NOT NULL
    )
");

// Pastikan tabel `sensor_data` ada
$db->exec("
    CREATE TABLE IF NOT EXISTS sensor_data (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        cahaya INTEGER NOT NULL,
        intensitas_air INTEGER NOT NULL,
        aksi_sensor TEXT NOT NULL,
        timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Pastikan tabel `perintah` hanya memiliki satu record
$result = $db->query("SELECT COUNT(*) as count FROM perintah");
$count = $result->fetchArray(SQLITE3_ASSOC)['count'];

if ($count == 0) {
    // Buat record awal jika belum ada
    $db->exec("INSERT INTO perintah (otomatis, aksi) VALUES (1, -1)");
}

// Perbarui nilai jika ada request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otomatis = isset($_POST['otomatis']) ? intval($_POST['otomatis']) : 1;
    $aksi = isset($_POST['aksi']) ? intval($_POST['aksi']) : -1;

    // Perbarui record pada tabel
    $stmt = $db->prepare("UPDATE perintah SET otomatis = :otomatis, aksi = :aksi, timestamp = CURRENT_TIMESTAMP WHERE id = 1");
    $stmt->bindValue(':otomatis', $otomatis, SQLITE3_INTEGER);
    $stmt->bindValue(':aksi', $aksi, SQLITE3_INTEGER);
    $stmt->execute();
}

// Ambil data terkini dari tabel `perintah`
$currentData = $db->query("SELECT * FROM perintah WHERE id = 1")->fetchArray(SQLITE3_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Jemuran Otomatis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #d4e4ff, #c2dbff);
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .status-box {
            padding: 15px;
            background: #f0f8ff;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: left;
        }

        .sensor-data {
            margin-top: 20px;
            padding: 15px;
            background: #eaf7e6;
            border-radius: 10px;
            font-size: 14px;
        }

        .btn {
            padding: 10px 20px;
            margin: 10px 5px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background: #45a049;
        }

        .btn-danger {
            background: #f44336;
        }

        .btn-danger:hover {
            background: #e53935;
        }
    </style>
    <script>
        // Function untuk refresh data sensor setiap 1 detik
        function refreshSensorData() {
            fetch('get_latest_sensor.php')
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        const sensor = data.data;
                        document.getElementById('sensorCahaya').textContent = sensor.cahaya;
                        document.getElementById('sensorAir').textContent = sensor.intensitas_air;
                        document.getElementById('sensorAksi').textContent = sensor.aksi_sensor;
                        document.getElementById('sensorTimestamp').textContent = sensor.timestamp;
                    } else {
                        console.error("Failed to fetch sensor data:", data.message);
                    }
                })
                .catch(error => console.error("Error fetching sensor data:", error));
        }

        // Refresh data setiap 1 detik
        setInterval(refreshSensorData, 1000);
    </script>
</head>
<body>
    <div class="container">
        <h1>Kontrol Jemuran Otomatis</h1>

        <div class="status-box">
            <strong>Status Saat Ini:</strong>
            <p><strong>Mode:</strong> <?= $currentData['otomatis'] ? "Otomatis" : "Manual"; ?></p>
            <p><strong>Aksi:</strong> <?= $currentData['aksi'] == 0 ? "Jemuran Keluar" : ($currentData['aksi'] == 1 ? "Jemuran Masuk" : "Tidak Ada Aksi"); ?></p>
        </div>

        <form method="POST">
            <label>
                <strong>Mode:</strong>
                <select name="otomatis">
                    <option value="1" <?= $currentData['otomatis'] ? "selected" : ""; ?>>Otomatis</option>
                    <option value="0" <?= !$currentData['otomatis'] ? "selected" : ""; ?>>Manual</option>
                </select>
            </label>
            <br><br>

            <label>
                <strong>Aksi:</strong>
                <select name="aksi">
                    <option value="-1" <?= $currentData['aksi'] == -1 ? "selected" : ""; ?>>Tidak Ada Aksi</option>
                    <option value="0" <?= $currentData['aksi'] == 0 ? "selected" : ""; ?>>Jemuran Keluar</option>
                    <option value="1" <?= $currentData['aksi'] == 1 ? "selected" : ""; ?>>Jemuran Masuk</option>
                </select>
            </label>
            <br><br>

            <button class="btn" type="submit">Simpan</button>
        </form>

        <div class="sensor-data">
            <h3>Data Sensor Terkini</h3>
            <p><strong>Cahaya:</strong> <span id="sensorCahaya">Loading...</span></p>
            <p><strong>Intensitas Air:</strong> <span id="sensorAir">Loading...</span></p>
            <p><strong>Aksi Sensor:</strong> <span id="sensorAksi">Loading...</span></p>
            <p><strong>Timestamp:</strong> <span id="sensorTimestamp">Loading...</span></p>
        </div>
    </div>
</body>
</html>
