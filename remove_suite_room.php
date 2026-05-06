<?php
require_once 'config/database.php';

// Delete any Suite Room entries from the database
$database = new Database();
$conn = $database->getConnection();

$sql = "DELETE FROM rooms WHERE name = 'Suite Room'";
if ($conn->query($sql) === TRUE) {
    echo "Suite Room entries removed successfully from database.<br>";
} else {
    echo "Error removing Suite Room entries: " . $conn->error . "<br>";
}

$conn->close();

echo "<br><strong>Suite Room has been completely removed from the booking system.</strong><br>";
echo "<a href='booking.php'>Return to Booking Page</a>";
?>
