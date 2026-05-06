<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Delete duplicate rooms (IDs 6 and 7)
$duplicateIds = [6, 7];

foreach ($duplicateIds as $roomId) {
    $sql = "DELETE FROM rooms WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $roomId);
    
    if ($stmt->execute()) {
        echo "Room ID $roomId (duplicate) deleted successfully.<br>";
    } else {
        echo "Error deleting room ID $roomId: " . $conn->error . "<br>";
    }
    $stmt->close();
}

$conn->close();

echo "<br><strong>Duplicate rooms removed successfully!</strong><br>";
echo "<a href='check_rooms.php'>Check Room List</a> | ";
echo "<a href='booking.php'>Return to Booking Page</a>";
?>
