<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$order_no = $data['order_no'] ?? '';
$payment_method = $data['payment_method'] ?? 'cod';

$stmt = $pdo->prepare("UPDATE orders SET payment_method = ?, payment_status = 'paid' WHERE order_no = ?");
$stmt->execute([$payment_method, $order_no]);

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'message' => 'Payment successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
}
