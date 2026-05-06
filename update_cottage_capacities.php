<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Update cottage capacities
$cottageUpdates = [
    'Cottage A' => '8-12',
    'Cottage B' => '12-16', 
    'Kubo Cottage' => '20-25'
];

foreach ($cottageUpdates as $name => $capacity) {
    $sql = "UPDATE cottages SET capacity = ? WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $capacity, $name);
    
    if ($stmt->execute()) {
        echo "Updated $name capacity to $capacity successfully.<br>";
    } else {
        echo "Error updating $name capacity: " . $conn->error . "<br>";
    }
    $stmt->close();
}

$conn->close();

echo "<br><strong>Cottage capacities updated successfully!</strong><br>";
echo "<a href='booking.php'>Return to Booking Page</a>";
?>
