<?php

// Consumer dashboard: list active products with an order button

include "db.php";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Query to select active products

$result = $conn->query("SELECT * FROM products WHERE status = 'active'");

// Check if the query was successful

if ($result && $result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "Product ID: " . h($row['id']) . "<br>\n";
        echo "Product Name: " . h($row['name']) . "<br>\n";
        echo "Product Price: " . h($row['price']) . "<br>\n";
        echo "<form action='place_order.php' method='post'>";
        echo "<input type='hidden' name='product_id' value='" . h($row['id']) . "'>";
        echo "<input type='submit' value='Place Order'>";
        echo "</form><hr>\n";
    }
}

// Close the connection

$conn->close();

?>