<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

$startDate = $_GET['start_date'] ?? null;
$endDate = $_GET['end_date'] ?? null;


if (!$startDate || !$endDate) {
    $defaultRange = db()->query('SELECT MIN(DATE(req_dt)) AS min_date, MAX(DATE(req_dt)) AS max_date FROM assdt_service_consumption_table');
    $defaults = $defaultRange ? $defaultRange->fetch_assoc() : null;
    $startDate = $startDate ?: ($defaults['min_date'] ?? date('Y-m-01'));
    $endDate = $endDate ?: ($defaults['max_date'] ?? date('Y-m-d'));
}

$startTimestamp = strtotime($startDate);
$endTimestamp = strtotime($endDate);

if (!$startTimestamp || !$endTimestamp || $startTimestamp > $endTimestamp) {
    echo json_encode(['success' => false, 'message' => 'Invalid date range supplied.']);
    exit;
}

$startDateTime = date('Y-m-d 00:00:00', $startTimestamp);
$endDateTime = date('Y-m-d 23:59:59', $endTimestamp);

$stmt = db()->prepare('
    SELECT user_id, servicetype, SUM(transamt) AS total_trans
    FROM assdt_service_consumption_table
    WHERE req_dt BETWEEN ? AND ?
    GROUP BY user_id, servicetype
    ORDER BY user_id ASC, servicetype ASC
');
$stmt->bind_param('ss', $startDateTime, $endDateTime);
$stmt->execute();
$result = $stmt->get_result();

$serviceTypes = [];
$data = [];

while ($row = $result->fetch_assoc()) {
    $service = $row['servicetype'];
    $userId = $row['user_id'];

    if (!in_array($service, $serviceTypes, true)) {
        $serviceTypes[] = $service;
    }

    if (!isset($data[$userId])) {
        $data[$userId] = [];
    }

    $data[$userId][$service] = (float)$row['total_trans'];
}

sort($serviceTypes);

$columns = array_merge(['User ID'], $serviceTypes);
$rows = [];

foreach ($data as $userId => $mapping) {
    $row = [$userId];
    foreach ($serviceTypes as $service) {
        $row[] = number_format($mapping[$service] ?? 0, 2, '.', '');
    }
    $rows[] = $row;
}

echo json_encode([
    'success' => true,
    'columns' => $columns,
    'rows' => $rows,
    'message' => $rows ? null : 'No transactions found for the selected range.',
    'range' => [
        'start' => substr($startDateTime, 0, 10),
        'end' => substr($endDateTime, 0, 10),
    ],
]);

