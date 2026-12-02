<?php

// Stock levels and transactions report

include "db.php";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Query to select all stock levels

$result = $conn->query("SELECT * FROM products");

// Check if the query was successful

if ($result && $result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "Product: " . h($row['name']) . " — Stock Level: " . h($row['stock_level']) . "<br>\n";
    }
}

// Query to select all transactions

$result = $conn->query("SELECT * FROM transactions");

// Check if the query was successful

if ($result && $result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "Transaction ID: " . h($row['transaction_id']) . "<br>\n";
        echo "Product ID: " . h($row['product_id']) . "<br>\n";
        echo "Customer Name: " . h($row['customer_name']) . "<br>\n";
        echo "Order Date: " . h($row['order_date']) . "<br>\n<hr>\n";
    }
}

// Close the connection

$conn->close();

?>