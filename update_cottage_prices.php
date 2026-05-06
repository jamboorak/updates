<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Update cottage prices
$cottages = [
    'Cottage A' => 750.00,
    'Kubo Cottage' => 1000.00,
    'Kubo Cottage with Room' => 1500.00
];

foreach ($cottages as $name => $price) {
    $sql = "UPDATE cottages SET price_per_night = ? WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ds", $price, $name);
    
    if ($stmt->execute()) {
        echo "Updated $name price to ₱" . number_format($price, 2) . "<br>";
    } else {
        echo "Error updating $name: " . $conn->error . "<br>";
    }
    $stmt->close();
}

$conn->close();

echo "<br><strong>Cottage prices updated successfully!</strong><br>";
echo "<a href='booking.php'>Return to Booking Page</a>";
?>
