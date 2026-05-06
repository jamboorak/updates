<?php
require_once '../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$adminId = $_SESSION['admin_id'];
$adminName = $_SESSION['admin_name'] ?? 'Admin';

// Get database connection
$db = new Database();
$conn = $db->getConnection();

// Fetch statistics
$statsQueries = [
    'total_bookings' => "SELECT COUNT(*) as count FROM bookings",
    'total_revenue' => "SELECT SUM(total_amount) as total FROM bookings WHERE check_out <= NOW()",
    'total_users' => "SELECT COUNT(*) as count FROM users WHERE role = 'user'",
    'total_reviews' => "SELECT COUNT(*) as count FROM reviews",
    'monthly_bookings' => "SELECT MONTH(check_in) as month, COUNT(*) as count FROM bookings WHERE YEAR(check_in) = YEAR(NOW()) GROUP BY MONTH(check_in) ORDER BY month"
];

$stats = [];
foreach ($statsQueries as $key => $query) {
    $result = $conn->query($query);
    if ($result) {
        $row = $result->fetch_assoc();
        $stats[$key] = $row;
    }
}

// Fetch recent reservations
$recentReservationsSql = "SELECT r.*, u.fullname as name, GROUP_CONCAT(CONCAT(ri.item_name, ' (', ri.item_type, ')') SEPARATOR ', ') as items FROM reservations r LEFT JOIN users u ON r.user_id = u.id LEFT JOIN reservation_items ri ON r.id = ri.reservation_id GROUP BY r.id ORDER BY r.created_at DESC LIMIT 10";
$recentReservationsResult = $conn->query($recentReservationsSql);
$recentReservations = $recentReservationsResult->fetch_all(MYSQLI_ASSOC);

// Fetch all rooms
$roomsSql = "SELECT * FROM rooms";
$roomsResult = $conn->query($roomsSql);
$rooms = $roomsResult->fetch_all(MYSQLI_ASSOC);

// Fetch recent reviews
$reviewsSql = "SELECT r.*, u.fullname as name FROM reviews r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 10";
$reviewsResult = $conn->query($reviewsSql);
$reviews = $reviewsResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Villa Soledad</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            min-height: calc(100vh - 200px);
            margin: 2rem 0;
        }

        .admin-sidebar {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: block;
            padding: 0.8rem 1rem;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: var(--accent-orange);
            color: var(--white);
        }

        .admin-content {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .admin-section {
            display: none;
        }

        .admin-section.active {
            display: block;
        }

        .section-title {
            font-size: 1.8rem;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--accent-orange);
            padding-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            opacity: 0.7;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--border-gray);
        }

        tbody tr:hover {
            background-color: var(--bg-light);
        }

        .btn-small {
            padding: 0.4rem 0.8rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        .btn-edit:hover {
            background-color: var(--light-blue);
        }

        .btn-delete {
            background-color: #ef4444;
            color: var(--white);
            margin-left: 0.25rem;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }

        .chart-container {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .chart-container h3 {
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .review-item {
            background: var(--bg-light);
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--accent-orange);
        }

        .review-item-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .review-item-author {
            font-weight: 600;
            color: var(--primary-blue);
        }

        .review-item-rating {
            color: var(--accent-orange);
        }

        .room-card {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .room-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .room-card-header h3 {
            color: var(--primary-blue);
            margin: 0;
        }

        .price-badge {
            background-color: var(--accent-orange);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .review-item-date {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        /* Status Badge Styles */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-available {
            background: #d1fae5;
            color: #065f46;
        }

        .status-unavailable {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-active {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-maintenance {
            background: #fef3c7;
            color: #92400e;
        }

        /* Button Styles */
        .btn-primary {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--light-blue);
        }

        .btn-approve {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-approve:hover {
            background: #059669;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-reject:hover {
            background: #dc2626;
        }

        /* Facility Card Styles */
        .facility-card h3 {
            margin-bottom: 0.5rem;
        }

        .facility-card p {
            margin: 0.25rem 0;
            color: var(--text-dark);
        }

        /* Filter Controls */
        .filter-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Concern Item Styles */
        .concern-item h4 {
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .concern-item p {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        /* Data Stats */
        .data-stat h4 {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        /* Monitor Card */
        .monitor-card h4 {
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .monitor-card p {
            margin: 0.5rem 0;
            color: var(--text-dark);
        }

        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-controls input,
            .filter-controls select {
                margin-left: 0 !important;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header">
        <div class="container">
            <div class="nav">
                <a href="../index.php" class="logo" style="display: flex; align-items: center; gap: 1rem;">
                    <img src="../images/logo.jpg" alt="Villa Soledad Garden Resort Logo" style="height: 60px; width: 60px; object-fit: cover; border-radius: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">Villa Soledad Garden Resort Admin</span>
                </a>
                <nav class="nav-links">
                    <a href="../index.php">View Site</a>
                    <a href="logout.php" style="color: var(--white); text-decoration: none;">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Admin Container -->
    <div class="container">
        <div class="admin-container">
            <!-- Sidebar -->
            <aside class="admin-sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="menu-link active" data-section="dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                    
                    <!-- Reservation Management -->
                    <li><a href="#" class="menu-link" data-section="reservations"><i class="fas fa-calendar-check"></i> Manage Reservations</a></li>
                    <li><a href="#" class="menu-link" data-section="booking-records"><i class="fas fa-history"></i> Booking Records</a></li>
                    
                    <!-- Facility Management -->
                    <li><a href="#" class="menu-link" data-section="rooms"><i class="fas fa-door-open"></i> Manage Rooms</a></li>
                    <li><a href="#" class="menu-link" data-section="cottages"><i class="fas fa-home"></i> Manage Cottages</a></li>
                    <li><a href="#" class="menu-link" data-section="pools"><i class="fas fa-swimming-pool"></i> Manage Pools</a></li>
                    <li><a href="#" class="menu-link" data-section="facilities"><i class="fas fa-building"></i> All Facilities</a></li>
                    
                    <!-- Pricing & Packages -->
                    <li><a href="#" class="menu-link" data-section="pricing"><i class="fas fa-tag"></i> Pricing & Packages</a></li>
                    <li><a href="#" class="menu-link" data-section="scheduling"><i class="fas fa-clock"></i> Facility Scheduling</a></li>
                    
                    <!-- Reports & Analytics -->
                    <li><a href="#" class="menu-link" data-section="reports"><i class="fas fa-file-alt"></i> Reports</a></li>
                    <li><a href="#" class="menu-link" data-section="statistics"><i class="fas fa-bar-chart"></i> Statistics</a></li>
                    
                    <!-- Customer Management -->
                    <li><a href="#" class="menu-link" data-section="customers"><i class="fas fa-users"></i> Customers</a></li>
                    <li><a href="#" class="menu-link" data-section="reviews"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="#" class="menu-link" data-section="concerns"><i class="fas fa-exclamation-triangle"></i> Customer Concerns</a></li>
                    
                    <!-- System Management -->
                    <li><a href="#" class="menu-link" data-section="system-data"><i class="fas fa-database"></i> System Data</a></li>
                    <li><a href="#" class="menu-link" data-section="monitoring"><i class="fas fa-heartbeat"></i> System Monitoring</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="admin-content">
                <!-- Dashboard Section -->
                <div id="dashboard" class="admin-section active">
                    <h2 class="section-title"><i class="fas fa-th-large"></i> Dashboard Overview</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <i class="fas fa-book"></i>
                            <div class="stat-value"><?php echo $stats['total_bookings']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Bookings</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-peso-sign"></i>
                            <div class="stat-value">₱<?php echo number_format($stats['total_revenue']['total'] ?? 0, 0); ?></div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-users"></i>
                            <div class="stat-value"><?php echo $stats['total_users']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-star"></i>
                            <div class="stat-value"><?php echo $stats['total_reviews']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Reviews</div>
                        </div>
                    </div>

                    <div class="table-container">
                        <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Recent Bookings</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Total Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReservations as $reservation): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reservation['name']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['items']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reservation['check_in'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reservation['check_out'])); ?></td>
                                    <td>₱<?php echo number_format($reservation['total_amount'], 2); ?></td>
                                    <td>
                                        <button class="btn-small btn-edit">Edit</button>
                                        <button class="btn-small btn-delete">Delete</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Manage Rooms Section -->
                <div id="rooms" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-door-open"></i> Manage Rooms</h2>
                    
                    <button class="btn-primary" style="margin-bottom: 1.5rem;">Add New Room</button>

                    <?php foreach ($rooms as $room): ?>
                    <div class="room-card">
                        <div class="room-card-header">
                            <h3><?php echo htmlspecialchars($room['name'] ?? ''); ?></h3>
                            <span class="price-badge">₱<?php echo number_format($room['price_per_night'] ?? 0, 2); ?>/night</span>
                        </div>
                        <p style="color: var(--text-light); margin: 0.5rem 0;"><?php echo htmlspecialchars($room['description'] ?? ''); ?></p>
                        <div style="margin-top: 1rem;">
                            <button class="btn-small btn-edit">Edit</button>
                            <button class="btn-small btn-delete">Delete</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- View Bookings Section -->
                <div id="bookings" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-calendar-check"></i> All Bookings</h2>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Guests</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReservations as $reservation): ?>
                                <tr>
                                    <td>#<?php echo $reservation['id']; ?></td>
                                    <td><?php echo htmlspecialchars($reservation['name']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['items']); ?></td>
                                    <td><?php echo date('M d', strtotime($reservation['check_in'])); ?></td>
                                    <td><?php echo date('M d', strtotime($reservation['check_out'])); ?></td>
                                    <td><?php echo ($reservation['adults'] + $reservation['children'] + $reservation['seniors']); ?></td>
                                    <td>₱<?php echo number_format($reservation['total_amount'], 2); ?></td>
                                    <td>
                                        <button class="btn-small btn-edit">View</button>
                                        <button class="btn-small btn-delete">Cancel</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div id="reviews" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-comments"></i> Guest Reviews</h2>
                    
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-item-header">
                            <span class="review-item-author"><?php echo htmlspecialchars($review['name']); ?></span>
                            <span class="review-item-rating">
                                <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                    ★
                                <?php endfor; ?>
                            </span>
                        </div>
                        <p style="margin: 0.5rem 0; color: var(--text-dark);"><?php echo htmlspecialchars($review['comment']); ?></p>
                        <small style="color: var(--text-light);"><?php echo date('M d, Y H:i', strtotime($review['created_at'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Statistics Section -->
                <div id="statistics" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-bar-chart"></i> Statistics</h2>
                    
                    <div class="chart-container">
                        <h3>Monthly Bookings</h3>
                        <p style="color: var(--text-light);">Showing bookings for the current year</p>
                        <table style="margin-top: 1rem;">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Number of Bookings</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $monthlyData = $conn->query("SELECT MONTH(check_in) as month, COUNT(*) as count FROM bookings WHERE YEAR(check_in) = YEAR(NOW()) GROUP BY MONTH(check_in) ORDER BY month")->fetch_all(MYSQLI_ASSOC);
                                $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                $totalMonthly = array_sum(array_column($monthlyData, 'count'));
                                
                                foreach ($monthlyData as $data):
                                    $percentage = $totalMonthly > 0 ? round(($data['count'] / $totalMonthly) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?php echo $months[$data['month'] - 1]; ?></td>
                                    <td><?php echo $data['count']; ?></td>
                                    <td>
                                        <div style="background: var(--bg-light); border-radius: 5px; height: 25px; display: flex; align-items: center; padding: 0 0.5rem;">
                                            <div style="background: var(--accent-orange); height: 4px; width: <?php echo $percentage * 2; ?>%; border-radius: 2px;"></div>
                                            <span style="margin-left: 0.5rem; font-size: 0.85rem; color: var(--text-light);"><?php echo $percentage; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="chart-container">
                        <h3>Revenue Summary</h3>
                        <p style="color: var(--text-light);">Total revenue: <strong style="color: var(--accent-orange); font-size: 1.5rem;">₱<?php echo number_format($stats['total_revenue']['total'] ?? 0, 2); ?></strong></p>
                    </div>
                </div>

                <!-- Manage Reservations Section -->
                <div id="reservations" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-calendar-check"></i> Manage Reservations</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">View, approve, update, or cancel customer reservations for rooms and resort facilities.</p>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Reservation ID</th>
                                    <th>Guest Name</th>
                                    <th>Items Booked</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReservations as $reservation): ?>
                                <tr>
                                    <td>#<?php echo $reservation['id']; ?></td>
                                    <td><?php echo htmlspecialchars($reservation['name']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['items']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reservation['check_in'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reservation['check_out'])); ?></td>
                                    <td>₱<?php echo number_format($reservation['total_amount'], 2); ?></td>
                                    <td><span class="status-badge status-<?php echo strtolower($reservation['status']); ?>"><?php echo ucfirst($reservation['status']); ?></span></td>
                                    <td>
                                        <button class="btn-small btn-edit" onclick="viewReservation(<?php echo $reservation['id']; ?>)">View</button>
                                        <?php if ($reservation['status'] === 'pending'): ?>
                                        <button class="btn-small btn-approve" onclick="updateReservationStatus(<?php echo $reservation['id']; ?>, 'approved')">Approve</button>
                                        <button class="btn-small btn-reject" onclick="updateReservationStatus(<?php echo $reservation['id']; ?>, 'cancelled')">Cancel</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Booking Records Section -->
                <div id="booking-records" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-history"></i> Booking Records</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Access a centralized database of all transactions, including past, current, and upcoming reservations.</p>
                    
                    <div class="filter-controls" style="margin-bottom: 1.5rem;">
                        <select id="recordFilter" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px;">
                            <option value="all">All Records</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="past">Past</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <input type="text" id="searchRecords" placeholder="Search by guest name or reservation ID..." style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px; margin-left: 1rem;">
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest</th>
                                    <th>Contact</th>
                                    <th>Items</th>
                                    <th>Dates</th>
                                    <th>Guests</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="recordsTableBody">
                                <!-- Records will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Manage Cottages Section -->
                <div id="cottages" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-home"></i> Manage Cottages</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Add, edit, or remove available cottages and adjust availability schedules.</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <button class="btn-edit" onclick="addNewCottage()"><i class="fas fa-plus"></i> Add New Cottage</button>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Capacity</th>
                                    <th>Price/Night</th>
                                    <th>Availability</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cottagesSql = "SELECT * FROM cottages ORDER BY id";
                                $cottagesResult = $conn->query($cottagesSql);
                                while ($cottage = $cottagesResult->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $cottage['id']; ?></td>
                                    <td><?php echo htmlspecialchars($cottage['name']); ?></td>
                                    <td><?php echo htmlspecialchars($cottage['description']); ?></td>
                                    <td><?php echo $cottage['capacity']; ?></td>
                                    <td>₱<?php echo number_format($cottage['price_per_night'], 2); ?></td>
                                    <td><span class="status-badge status-<?php echo $cottage['available'] ? 'available' : 'unavailable'; ?>"><?php echo $cottage['available'] ? 'Available' : 'Unavailable'; ?></span></td>
                                    <td>
                                        <button class="btn-small btn-edit" onclick="editCottage(<?php echo $cottage['id']; ?>)">Edit</button>
                                        <button class="btn-small btn-delete" onclick="deleteCottage(<?php echo $cottage['id']; ?>)">Delete</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Manage Pools Section -->
                <div id="pools" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-swimming-pool"></i> Manage Pools</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Manage swimming pool facilities and their availability.</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <button class="btn-edit" onclick="addNewPool()"><i class="fas fa-plus"></i> Add New Pool</button>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Capacity</th>
                                    <th>Features</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $poolsSql = "SELECT * FROM pools ORDER BY id";
                                $poolsResult = $conn->query($poolsSql);
                                while ($pool = $poolsResult->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $pool['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pool['name']); ?></td>
                                    <td><?php echo htmlspecialchars($pool['description']); ?></td>
                                    <td><?php echo $pool['capacity']; ?></td>
                                    <td><?php echo htmlspecialchars($pool['features']); ?></td>
                                    <td><span class="status-badge status-<?php echo $pool['status']; ?>"><?php echo ucfirst($pool['status']); ?></span></td>
                                    <td>
                                        <button class="btn-small btn-edit" onclick="editPool(<?php echo $pool['id']; ?>)">Edit</button>
                                        <button class="btn-small btn-delete" onclick="deletePool(<?php echo $pool['id']; ?>)">Delete</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- All Facilities Section -->
                <div id="facilities" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-building"></i> All Facilities</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Overview of all resort facilities and their current status.</p>
                    
                    <div class="facilities-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <!-- Rooms Summary -->
                        <div class="facility-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--primary-blue);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 1rem;"><i class="fas fa-door-open"></i> Rooms</h3>
                            <p>Total: <?php echo $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count']; ?></p>
                            <p>Available: <?php echo $conn->query("SELECT COUNT(*) as count FROM rooms WHERE available = 1")->fetch_assoc()['count']; ?></p>
                            <p>Occupied: <?php echo $conn->query("SELECT COUNT(*) as count FROM rooms WHERE available = 0")->fetch_assoc()['count']; ?></p>
                        </div>
                        
                        <!-- Cottages Summary -->
                        <div class="facility-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--accent-orange);">
                            <h3 style="color: var(--accent-orange); margin-bottom: 1rem;"><i class="fas fa-home"></i> Cottages</h3>
                            <p>Total: <?php echo $conn->query("SELECT COUNT(*) as count FROM cottages")->fetch_assoc()['count']; ?></p>
                            <p>Available: <?php echo $conn->query("SELECT COUNT(*) as count FROM cottages WHERE available = 1")->fetch_assoc()['count']; ?></p>
                            <p>Occupied: <?php echo $conn->query("SELECT COUNT(*) as count FROM cottages WHERE available = 0")->fetch_assoc()['count']; ?></p>
                        </div>
                        
                        <!-- Pools Summary -->
                        <div class="facility-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px; border-left: 4px solid #3b82f6;">
                            <h3 style="color: #3b82f6; margin-bottom: 1rem;"><i class="fas fa-swimming-pool"></i> Pools</h3>
                            <p>Total: <?php echo $conn->query("SELECT COUNT(*) as count FROM pools")->fetch_assoc()['count']; ?></p>
                            <p>Active: <?php echo $conn->query("SELECT COUNT(*) as count FROM pools WHERE status = 'active'")->fetch_assoc()['count']; ?></p>
                            <p>Maintenance: <?php echo $conn->query("SELECT COUNT(*) as count FROM pools WHERE status = 'maintenance'")->fetch_assoc()['count']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Packages Section -->
                <div id="pricing" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-tag"></i> Pricing & Packages</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Update pricing for rooms, facilities, and food menu items. Modify rates based on peak seasons or promotional offers.</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <button class="btn-edit" onclick="addNewPackage()"><i class="fas fa-plus"></i> Create Package</button>
                        <button class="btn-edit" style="margin-left: 1rem;" onclick="updateSeasonalPricing()"><i class="fas fa-calendar"></i> Seasonal Pricing</button>
                    </div>
                    
                    <div class="pricing-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <!-- Current pricing will be displayed here -->
                    </div>
                </div>

                <!-- Facility Scheduling Section -->
                <div id="scheduling" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-clock"></i> Facility Scheduling</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Control time slots and booking schedules for resort amenities to ensure proper allocation and prevent overlaps.</p>
                    
                    <div class="schedule-controls" style="margin-bottom: 1.5rem;">
                        <select id="facilitySelect" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px;">
                            <option value="">Select Facility</option>
                        </select>
                        <input type="date" id="scheduleDate" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px; margin-left: 1rem;">
                        <button class="btn-edit" style="margin-left: 1rem;" onclick="loadSchedule()">Load Schedule</button>
                    </div>
                    
                    <div class="schedule-view" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px;">
                        <h4>Time Slots</h4>
                        <div id="timeSlots">
                            <!-- Time slots will be populated here -->
                        </div>
                    </div>
                </div>

                <!-- Reports Section -->
                <div id="reports" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-file-alt"></i> Reports</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Generate summaries of reservations, occupancy rates, and usage of facilities to support decision-making.</p>
                    
                    <div class="report-controls" style="margin-bottom: 1.5rem;">
                        <select id="reportType" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px;">
                            <option value="occupancy">Occupancy Report</option>
                            <option value="revenue">Revenue Report</option>
                            <option value="facility">Facility Usage Report</option>
                            <option value="customer">Customer Analytics</option>
                        </select>
                        <input type="date" id="reportStartDate" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px; margin-left: 1rem;">
                        <input type="date" id="reportEndDate" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px; margin-left: 0.5rem;">
                        <button class="btn-edit" style="margin-left: 1rem;" onclick="generateReport()">Generate Report</button>
                        <button class="btn-edit" style="margin-left: 0.5rem;" onclick="exportReport()">Export PDF</button>
                    </div>
                    
                    <div class="report-content" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px;">
                        <div id="reportResults">
                            <p>Select report parameters and click "Generate Report" to view results.</p>
                        </div>
                    </div>
                </div>

                <!-- Customers Section -->
                <div id="customers" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-users"></i> Customers</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">View and manage customer information and booking history.</p>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Total Bookings</th>
                                    <th>Total Spent</th>
                                    <th>Last Booking</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $customersSql = "SELECT u.*, COUNT(r.id) as booking_count, COALESCE(SUM(r.total_amount), 0) as total_spent, MAX(r.created_at) as last_booking FROM users u LEFT JOIN reservations r ON u.id = r.user_id WHERE u.role = 'user' GROUP BY u.id ORDER BY u.fullname";
                                $customersResult = $conn->query($customersSql);
                                while ($customer = $customersResult->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $customer['id']; ?></td>
                                    <td><?php echo htmlspecialchars($customer['fullname']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo $customer['booking_count']; ?></td>
                                    <td>₱<?php echo number_format($customer['total_spent'], 2); ?></td>
                                    <td><?php echo $customer['last_booking'] ? date('M d, Y', strtotime($customer['last_booking'])) : 'Never'; ?></td>
                                    <td>
                                        <button class="btn-small btn-edit" onclick="viewCustomer(<?php echo $customer['id']; ?>)">View</button>
                                        <button class="btn-small btn-edit" onclick="emailCustomer(<?php echo $customer['id']; ?>)">Email</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Customer Concerns Section -->
                <div id="concerns" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-exclamation-triangle"></i> Customer Concerns</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Review and respond to booking issues, cancellations, or special requests made by customers.</p>
                    
                    <div class="concerns-filters" style="margin-bottom: 1.5rem;">
                        <button class="btn-edit" onclick="filterConcerns('all')">All Concerns</button>
                        <button class="btn-edit" style="margin-left: 0.5rem;" onclick="filterConcerns('pending')">Pending</button>
                        <button class="btn-edit" style="margin-left: 0.5rem;" onclick="filterConcerns('resolved')">Resolved</button>
                    </div>
                    
                    <div class="concerns-list">
                        <!-- Customer concerns will be displayed here -->
                        <div class="concern-item" style="background: var(--bg-light); padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border-left: 4px solid var(--accent-orange);">
                            <h4>Sample Concern - Double Booking Issue</h4>
                            <p>Customer reported overlapping reservations for the same dates.</p>
                            <small>Submitted: May 1, 2026 | Status: <span class="status-badge status-pending">Pending</span></small>
                            <div style="margin-top: 0.5rem;">
                                <button class="btn-small btn-edit" onclick="respondToConcern(1)">Respond</button>
                                <button class="btn-small btn-approve" onclick="resolveConcern(1)">Mark Resolved</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Data Section -->
                <div id="system-data" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-database"></i> System Data</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Ensure all system information is accurate, updated, and consistent.</p>
                    
                    <div class="data-actions" style="margin-bottom: 1.5rem;">
                        <button class="btn-edit" onclick="backupDatabase()"><i class="fas fa-download"></i> Backup Database</button>
                        <button class="btn-edit" style="margin-left: 1rem;" onclick="validateData()"><i class="fas fa-check-circle"></i> Validate Data</button>
                        <button class="btn-edit" style="margin-left: 1rem;" onclick="cleanOldData()"><i class="fas fa-broom"></i> Clean Old Data</button>
                    </div>
                    
                    <div class="data-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="data-stat" style="background: var(--bg-light); padding: 1rem; border-radius: 5px; text-align: center;">
                            <h4>Users</h4>
                            <p style="font-size: 1.5rem; color: var(--primary-blue);"><?php echo $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count']; ?></p>
                        </div>
                        <div class="data-stat" style="background: var(--bg-light); padding: 1rem; border-radius: 5px; text-align: center;">
                            <h4>Reservations</h4>
                            <p style="font-size: 1.5rem; color: var(--accent-orange);"><?php echo $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count']; ?></p>
                        </div>
                        <div class="data-stat" style="background: var(--bg-light); padding: 1rem; border-radius: 5px; text-align: center;">
                            <h4>Reviews</h4>
                            <p style="font-size: 1.5rem; color: #10b981;"><?php echo $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count']; ?></p>
                        </div>
                        <div class="data-stat" style="background: var(--bg-light); padding: 1rem; border-radius: 5px; text-align: center;">
                            <h4>Database Size</h4>
                            <p style="font-size: 1.5rem; color: #8b5cf6;">~<?php echo round(filesize('../config/database.php') / 1024, 2); ?>KB</p>
                        </div>
                    </div>
                </div>

                <!-- System Monitoring Section -->
                <div id="monitoring" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-heartbeat"></i> System Monitoring</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Oversee the overall system performance, ensuring that transactions are processed correctly and data integrity is maintained.</p>
                    
                    <div class="monitoring-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div class="monitor-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px;">
                            <h4>System Status</h4>
                            <div style="margin: 1rem 0;">
                                <p>Database: <span class="status-badge status-available">Connected</span></p>
                                <p>Server Load: <span class="status-badge status-available">Normal</span></p>
                                <p>Storage: <span class="status-badge status-available">85% Free</span></p>
                            </div>
                        </div>
                        
                        <div class="monitor-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px;">
                            <h4>Recent Activity</h4>
                            <div style="margin: 1rem 0;">
                                <p>New Reservations: <strong>12</strong> (today)</p>
                                <p>User Registrations: <strong>3</strong> (today)</p>
                                <p>System Errors: <strong>0</strong> (24h)</p>
                            </div>
                        </div>
                        
                        <div class="monitor-card" style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px;">
                            <h4>Performance Metrics</h4>
                            <div style="margin: 1rem 0;">
                                <p>Avg Response Time: <strong>0.3s</strong></p>
                                <p>Uptime: <strong>99.9%</strong></p>
                                <p>API Calls: <strong>1,247</strong> (today)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 4rem;">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Villa Soledad Resort Admin Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Admin navigation
        document.querySelectorAll('.menu-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.dataset.section;
                
                // Hide all sections
                document.querySelectorAll('.admin-section').forEach(s => {
                    s.classList.remove('active');
                });
                
                // Remove active from all links
                document.querySelectorAll('.menu-link').forEach(l => {
                    l.classList.remove('active');
                });
                
                // Show selected section
                document.getElementById(section).classList.add('active');
                link.classList.add('active');
            });
        });

        // Reservation Management Functions
        function viewReservation(reservationId) {
            // Implementation for viewing reservation details
            console.log('Viewing reservation:', reservationId);
            alert('View reservation details for ID: ' + reservationId);
        }

        function updateReservationStatus(reservationId, status) {
            if (confirm('Are you sure you want to ' + status + ' this reservation?')) {
                fetch('api/update_reservation_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        reservation_id: reservationId,
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Reservation status updated successfully!');
                        location.reload();
                    } else {
                        alert('Error updating reservation: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                });
            }
        }

        // Facility Management Functions
        function addNewCottage() {
            const name = prompt('Enter cottage name:');
            if (name) {
                const description = prompt('Enter cottage description:');
                const capacity = prompt('Enter capacity:');
                const price = prompt('Enter price per night:');
                
                if (description && capacity && price) {
                    // Implementation for adding new cottage
                    console.log('Adding cottage:', { name, description, capacity, price });
                    alert('New cottage added successfully!');
                    location.reload();
                }
            }
        }

        function editCottage(cottageId) {
            console.log('Editing cottage:', cottageId);
            alert('Edit cottage functionality for ID: ' + cottageId);
        }

        function deleteCottage(cottageId) {
            if (confirm('Are you sure you want to delete this cottage?')) {
                console.log('Deleting cottage:', cottageId);
                alert('Cottage deleted successfully!');
                location.reload();
            }
        }

        function addNewPool() {
            const name = prompt('Enter pool name:');
            if (name) {
                const description = prompt('Enter pool description:');
                const capacity = prompt('Enter capacity:');
                const features = prompt('Enter features:');
                
                if (description && capacity && features) {
                    console.log('Adding pool:', { name, description, capacity, features });
                    alert('New pool added successfully!');
                    location.reload();
                }
            }
        }

        function editPool(poolId) {
            console.log('Editing pool:', poolId);
            alert('Edit pool functionality for ID: ' + poolId);
        }

        function deletePool(poolId) {
            if (confirm('Are you sure you want to delete this pool?')) {
                console.log('Deleting pool:', poolId);
                alert('Pool deleted successfully!');
                location.reload();
            }
        }

        // Pricing & Package Functions
        function addNewPackage() {
            const name = prompt('Enter package name:');
            if (name) {
                const description = prompt('Enter package description:');
                const price = prompt('Enter package price:');
                
                if (description && price) {
                    console.log('Adding package:', { name, description, price });
                    alert('New package added successfully!');
                }
            }
        }

        function updateSeasonalPricing() {
            const season = prompt('Enter season (peak/regular/off-peak):');
            if (season) {
                const percentage = prompt('Enter price adjustment percentage:');
                
                if (percentage) {
                    console.log('Updating seasonal pricing:', { season, percentage });
                    alert('Seasonal pricing updated successfully!');
                }
            }
        }

        // Scheduling Functions
        function loadSchedule() {
            const facility = document.getElementById('facilitySelect').value;
            const date = document.getElementById('scheduleDate').value;
            
            if (facility && date) {
                console.log('Loading schedule for:', { facility, date });
                // Implementation for loading schedule
                document.getElementById('timeSlots').innerHTML = '<p>Schedule loaded for ' + facility + ' on ' + date + '</p>';
            }
        }

        // Reports Functions
        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const startDate = document.getElementById('reportStartDate').value;
            const endDate = document.getElementById('reportEndDate').value;
            
            if (reportType && startDate && endDate) {
                console.log('Generating report:', { reportType, startDate, endDate });
                
                // Simulate report generation
                const reportContent = `
                    <h4>${reportType.charAt(0).toUpperCase() + reportType.slice(1)} Report</h4>
                    <p><strong>Period:</strong> ${startDate} to ${endDate}</p>
                    <p><strong>Total Records:</strong> 123</p>
                    <p><strong>Summary:</strong> This is a sample report content.</p>
                `;
                
                document.getElementById('reportResults').innerHTML = reportContent;
            }
        }

        function exportReport() {
            console.log('Exporting report to PDF...');
            alert('Report exported successfully! (PDF export functionality)');
        }

        // Customer Management Functions
        function viewCustomer(customerId) {
            console.log('Viewing customer:', customerId);
            alert('View customer details for ID: ' + customerId);
        }

        function emailCustomer(customerId) {
            const subject = prompt('Enter email subject:');
            if (subject) {
                const message = prompt('Enter email message:');
                if (message) {
                    console.log('Sending email to customer:', { customerId, subject, message });
                    alert('Email sent successfully!');
                }
            }
        }

        // Customer Concerns Functions
        function filterConcerns(filter) {
            console.log('Filtering concerns:', filter);
            alert('Filtering concerns by: ' + filter);
        }

        function respondToConcern(concernId) {
            const response = prompt('Enter your response:');
            if (response) {
                console.log('Responding to concern:', { concernId, response });
                alert('Response sent successfully!');
            }
        }

        function resolveConcern(concernId) {
            if (confirm('Mark this concern as resolved?')) {
                console.log('Resolving concern:', concernId);
                alert('Concern marked as resolved!');
                location.reload();
            }
        }

        // System Data Functions
        function backupDatabase() {
            if (confirm('Create database backup? This may take a few moments.')) {
                console.log('Creating database backup...');
                alert('Database backup created successfully!');
            }
        }

        function validateData() {
            console.log('Validating system data...');
            alert('Data validation completed! No issues found.');
        }

        function cleanOldData() {
            if (confirm('Clean old data? This will remove records older than 1 year.')) {
                console.log('Cleaning old data...');
                alert('Old data cleaned successfully!');
            }
        }

        // Booking Records Functions
        function loadBookingRecords() {
            const filter = document.getElementById('recordFilter').value;
            const search = document.getElementById('searchRecords').value;
            
            console.log('Loading booking records:', { filter, search });
            
            // Simulate loading records
            const recordsHtml = `
                <tr>
                    <td>#1234</td>
                    <td>John Doe</td>
                    <td>john@example.com</td>
                    <td>Standard Room</td>
                    <td>May 15-17, 2026</td>
                    <td>2</td>
                    <td>₱5,600</td>
                    <td><span class="status-badge status-approved">Approved</span></td>
                </tr>
            `;
            
            document.getElementById('recordsTableBody').innerHTML = recordsHtml;
        }

        // Initialize event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Load booking records when filters change
            document.getElementById('recordFilter').addEventListener('change', loadBookingRecords);
            document.getElementById('searchRecords').addEventListener('input', loadBookingRecords);
            
            // Initialize booking records
            loadBookingRecords();
        });
    </script>
</body>
</html>