<?php
require 'connection.php';

// Fetch the last 10 orders with their items
$stmt = $conn->query("
    SELECT o.id, o.order_number, o.customer_name, o.order_status, o.created_at,
           oi.product_name, oi.quantity, oi.line_total
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    ORDER BY o.created_at DESC
    LIMIT 10
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group items by order
$ordersById = [];
foreach ($orders as $row) {
    $orderId = $row['id'];
    if (!isset($ordersById[$orderId])) {
        $ordersById[$orderId] = [
            'id' => $orderId,
            'order_number' => $row['order_number'],
            'customer_name' => $row['customer_name'],
            'order_status' => $row['order_status'],
            'created_at' => $row['created_at'],
            'items' => []
        ];
    }
    if ($row['product_name']) {
        $ordersById[$orderId]['items'][] = [
            'product_name' => $row['product_name'],
            'quantity' => $row['quantity'],
            'line_total' => $row['line_total']
        ];
    }
}

$response = array_values($ordersById); // Re-index numerically

header('Content-Type: application/json');
echo json_encode(['success' => true, 'orders' => $response]);
?>