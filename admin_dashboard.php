<?php

// Admin dashboard: stock management and order history

include "db.php";

// Helper to escape output
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Query to select active products
$stmt = $conn->prepare("SELECT * FROM products WHERE status = 'active'");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table>
    <tr><th>Product ID</th><th>Product Name</th><th>Product Price</th><th>Stock Level</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . h($row['id']) . "</td><td>" . h($row['name']) . "</td><td>" . h($row['price']) . "</td><td>";
        echo "<form action='update_stock.php' method='post'>";
        echo "<input type='hidden' name='product_id' value='" . h($row['id']) . "'>";
        echo "<input type='number' name='stock_level' value='" . h($row['stock_level']) . "'>";
        echo "<input type='submit' value='Update Stock'>";
        echo "</form>";
        echo "</td><td><a href='admin_dashboard.php?product_id=" . h($row['id']) . "'>View Order History</a></td></tr>";
    }
    echo "</table>";
}

// Query to count total orders
$result = $conn->query("SELECT COUNT(*) as total_orders FROM orders");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p>Total Orders: " . h($row['total_orders']) . "</p>";
    }
}

// Order history filter — only when a product_id is requested, using a prepared statement
if (isset($_GET['product_id']) && ctype_digit($_GET['product_id'])) {
    $productId = (int)$_GET['product_id'];
    // Get orders that contain this product via order_items, joined with orders
    $stmt = $conn->prepare("
        SELECT o.id as order_id, o.order_number, o.customer_name, o.customer_email, o.customer_phone,
               o.order_status, o.payment_status, o.created_at as order_date, oi.product_name, oi.quantity, oi.line_total, o.notes
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE oi.product_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table>
        <tr><th>Order ID</th><th>Order #</th><th>Customer</th><th>Product</th><th>Quantity</th><th>Total</th><th>Status</th><th>Date</th><th>Notes</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>" . h($row['order_id']) . "</td>
                <td>" . h($row['order_number']) . "</td>
                <td>" . h($row['customer_name']) . "</td>
                <td>" . h($row['product_name']) . "</td>
                <td>" . h($row['quantity']) . "</td>
                <td>₱" . h(number_format($row['line_total'], 2)) . "</td>
                <td>" . h($row['order_status']) . "</td>
                <td>" . h($row['order_date']) . "</td>
                <td>" . ($row['notes'] ? h($row['notes']) : '—') . "</td>
                <td>
                    <form action='admin_api.php?action=orders/" . h($row['order_id']) . "' method='POST' style='display:inline'>
                        <input type='hidden' name='delete' value='1'>
                        <button type='submit' class='small-action' onclick='return confirm(\"Are you sure you want to delete this order?\");' style='margin:0 2px'>Delete</button>
                    </form>
                </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No pending orders found for this product.</p>";
    }
}

// Close the connection

$conn->close();

?>