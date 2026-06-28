<?php
// ==========================================
// save-data.php - يحفظ كل البيانات
// ==========================================

// استقبال البيانات
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// لو جات عن طريق GET (من Image)
if (!$data && isset($_GET['data'])) {
    $data = json_decode(urldecode($_GET['data']), true);
}

if (!$data) {
    $data = ['error' => 'No data'];
}

// نضيف معلومات إضافية
$data['server_ip'] = $_SERVER['REMOTE_ADDR'];
$data['server_time'] = date('Y-m-d H:i:s');

// نحفظ في ملفات
$date = date('Y-m-d');
$logFile = "facebook-data-{$date}.json";
$json = json_encode($data, JSON_PRETTY_PRINT) . ",\n";
file_put_contents($logFile, $json, FILE_APPEND);

// نرد
header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'file' => $logFile]);
?>