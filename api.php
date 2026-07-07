<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

function jsonResponse($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$action = $_REQUEST['action'] ?? 'get';

/* ----------------------------------------------------
   COMMON: API KEY CHECK (POST only)
-----------------------------------------------------*/
if ($action === 'post') {

    $api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';

    if (!$api_key) {
        jsonResponse(['status' => 'error', 'msg' => 'Missing API key']);
    }

    $stmtNode = $pdo->prepare(
        "SELECT id FROM nodes WHERE api_key = ? AND active = 1"
    );
    $stmtNode->execute([$api_key]);
    $node = $stmtNode->fetch(PDO::FETCH_ASSOC);

    if (!$node) {
        jsonResponse(['status' => 'error', 'msg' => 'Invalid API key']);
    }

    $node_id = (int)$node['id'];
}

/* ----------------------------------------------------
   GET — ΕΠΙΣΤΡΟΦΗ ΜΕΤΡΗΣΕΩΝ
-----------------------------------------------------*/
if ($action === 'get') {

    $limit = intval($_GET['limit'] ?? 50);
    if ($limit < 1) $limit = 1;
    if ($limit > 5000) $limit = 5000;

    $sql = "SELECT temp, humidity, meta, ts FROM readings ";
    $params = [];

    if (isset($_GET['node_id'])) {
        $sql .= "WHERE node_id = ? ";
        $params[] = intval($_GET['node_id']);
    }

    $sql .= "ORDER BY ts DESC LIMIT $limit";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $out = [];

    foreach ($rows as $row) {

      
        $co = null;
        if (!empty($row['meta'])) {
            $m = json_decode($row['meta'], true);
            if (json_last_error() === JSON_ERROR_NONE && isset($m['CO'])) {
                $co = floatval($m['CO']);
            }
        }

      
        $out[] = [
            'temperature' => $row['temp'] !== null ? floatval($row['temp']) : null,
            'humidity'    => $row['humidity'] !== null ? floatval($row['humidity']) : null,
            'CO'          => $co,
            'ts'          => $row['ts']
        ];
    }

    jsonResponse([
        'status' => 'ok',
        'data'   => array_reverse($out)
    ]);
}

/* ----------------------------------------------------
   POST — ΛΗΨΗ ΜΕΤΡΗΣΗΣ ΑΠΟ ESP32
-----------------------------------------------------*/
if ($action === 'post') {

    $raw  = file_get_contents('php://input');
    $data = $_POST;

    if ($raw) {
        $json = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $data = array_merge($data, $json);
        }
    }

    $sensor      = $data['sensor_id'] ?? 'sensor_1';
    $temperature = isset($data['temperature']) ? floatval($data['temperature']) : null;
    $humidity    = isset($data['humidity'])    ? floatval($data['humidity'])    : null;
    $CO          = isset($data['CO'])          ? floatval($data['CO'])          : null;

    /* --- VALIDATION --- */
    if ($temperature === null) {
        jsonResponse(['status' => 'error', 'msg' => 'Missing temperature']);
    }

    if ($temperature < -40 || $temperature > 80) {
        jsonResponse(['status' => 'error', 'msg' => 'Temperature out of range']);
    }

    if ($humidity !== null && ($humidity < 0 || $humidity > 100)) {
        jsonResponse(['status' => 'error', 'msg' => 'Humidity out of range']);
    }

    if ($CO !== null && $CO < 0) {
        jsonResponse(['status' => 'error', 'msg' => 'Invalid CO value']);
    }

    /* ------------------------------------------------
       SPIKE
    -------------------------------------------------*/
    $stmtLast = $pdo->prepare("
        SELECT temp, humidity, meta, ts
        FROM readings
        WHERE node_id = ? AND sensor_id = ?
        ORDER BY id DESC
        LIMIT 1
    ");
    $stmtLast->execute([$node_id, $sensor]);
    $last = $stmtLast->fetch(PDO::FETCH_ASSOC);

    if ($last) {

        $diffSec = time() - strtotime($last['ts']);

        if ($diffSec < 300) {

            if (abs($temperature - $last['temp']) > 10) {
                jsonResponse(['status' => 'error', 'msg' => 'Temperature spike']);
            }

            if ($humidity !== null && abs($humidity - $last['humidity']) > 30) {
                jsonResponse(['status' => 'error', 'msg' => 'Humidity spike']);
            }

            if ($CO !== null && !empty($last['meta'])) {
                $m = json_decode($last['meta'], true);
                if (isset($m['CO']) && abs($CO - $m['CO']) > 40) {
                    jsonResponse(['status' => 'error', 'msg' => 'CO spike']);
                }
            }
        }
    }

    /* ------------------------------------------------
       ΑΠΟΘΗΚΕΥΣΗ
    -------------------------------------------------*/
    $meta_json = json_encode(['CO' => $CO]);

    $stmt = $pdo->prepare("
        INSERT INTO readings (node_id, sensor_id, temp, humidity, meta, active)
        VALUES (?, ?, ?, ?, ?, 1)
    ");
    $stmt->execute([
        $node_id,
        $sensor,
        $temperature,
        $humidity,
        $meta_json
    ]);

    jsonResponse([
        'status'    => 'ok',
        'insert_id' => $pdo->lastInsertId()
    ]);
}


jsonResponse(['status' => 'error', 'msg' => 'Unknown action']);
