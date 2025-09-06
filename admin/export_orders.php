<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "cafe_management");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="order_list.csv"');

// Open file pointer connected to output stream
$output = fopen('php://output', 'w');

// Output CSV column headings
fputcsv($output, ['Order ID', 'User', 'Menu Item', 'Quantity', 'Total Price', 'Order Date']);

// SQL query with corrected table name
$sql = "SELECT 
            o.id AS order_id,
            u.id AS user_id,
            u.username,
            m.name AS menu_name,
            o.quantity,
            o.total_price,
            o.created_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN menus m ON o.menu_id = m.id
        ORDER BY o.created_at DESC";

$result = $conn->query($sql);

// Check if query was successful
if (!$result) {
    die("SQL Error: " . $conn->error);
}

// Write each row to CSV
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['order_id'],
        $row['username'] . " (ID: " . $row['user_id'] . ")",
        $row['menu_name'],
        $row['quantity'],
        '₹' . number_format($row['total_price'], 2),
        date("M d, Y – h:i A", strtotime($row['created_at']))
    ]);
}

// Close connection
fclose($output);
$conn->close();
exit;
?>
