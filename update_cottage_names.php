<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Update cottage names
$cottageUpdates = [
    'Kubo Cottage' => 'Cottage B',
    'Kubo Cottage with Room' => 'Kubo Cottage'
];

foreach ($cottageUpdates as $oldName => $newName) {
    $sql = "UPDATE cottages SET name = ? WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $newName, $oldName);
    
    if ($stmt->execute()) {
        echo "Updated '$oldName' to '$newName' successfully.<br>";
    } else {
        echo "Error updating '$oldName': " . $conn->error . "<br>";
    }
    $stmt->close();
}

$conn->close();

echo "<br><strong>Cottage names updated successfully!</strong><br>";
echo "<a href='booking.php'>Return to Booking Page</a>";
?>
