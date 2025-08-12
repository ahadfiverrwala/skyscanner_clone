<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$flight_searches = $pdo->prepare("SELECT * FROM flight_searches WHERE user_id = ? ORDER BY search_time DESC");
$flight_searches->execute([$user_id]);
$flights = $flight_searches->fetchAll();

$hotel_searches = $pdo->prepare("SELECT * FROM hotel_searches WHERE user_id = ? ORDER BY search_time DESC");
$hotel_searches->execute([$user_id]);
$hotels = $hotel_searches->fetchAll();

$bookings = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_time DESC");
$bookings->execute([$user_id]);
$bookings_list = $bookings->fetchAll();

// Get user info
$user_info = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_info->execute([$user_id]);
$user = $user_info->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SkyScanner Pro</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.03"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.03"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
            pointer-events: none;
            z-index: 1;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
        }
        
        .logo i {
            margin-right: 0.5rem;
            color: #FFD700;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .welcome-section {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
            padding: 2rem 0;
        }
        
        .welcome-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #FFD700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .welcome-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .stat-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-card .label {
            color: #666;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f3f4;
        }
        
        .section-header i {
            font-size: 1.5rem;
            color: #667eea;
            margin-right: 1rem;
        }
        
        .section-header h3 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f3f4;
            color: #495057;
        }
        
        .data-table tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }
        
        .no-data {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
            font-style: italic;
        }
        
        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        
        .quick-actions {
            grid-column: 1 / -1;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .quick-actions::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .quick-actions h3 {
            margin-bottom: 2rem;
            color: #333;
            font-size: 1.5rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .action-btn:hover::before {
            left: 100%;
        }
        
        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .action-btn i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 1rem;
            }
            
            .welcome-section h1 {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="home.php" class="logo">
            <i class="fas fa-plane"></i>
            SkyScanner Pro
        </a>
        <div class="nav-links">
            <a href="home.php"><i class="fas fa-home"></i> Home</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h1>
            <p>Your premium travel dashboard</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-plane"></i>
                <div class="number"><?php echo count($flights); ?></div>
                <div class="label">Flight Searches</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-hotel"></i>
                <div class="number"><?php echo count($hotels); ?></div>
                <div class="label">Hotel Searches</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-credit-card"></i>
                <div class="number"><?php echo count($bookings_list); ?></div>
                <div class="label">Total Bookings</div>
        </div>
    </div>
        
        <div class="dashboard-grid">
        <div class="section">
                <div class="section-header">
                    <i class="fas fa-plane-departure"></i>
                    <h3>Recent Flight Searches</h3>
                </div>
                <?php if (count($flights) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Route</th>
                    <th>Departure</th>
                    <th>Passengers</th>
                                <th>Date</th>
                </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($flights, 0, 5) as $flight): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($flight['origin']); ?> 
                                        <i class="fas fa-arrow-right"></i> 
                                        <?php echo htmlspecialchars($flight['destination']); ?>
                                    </td>
                        <td><?php echo $flight['departure_date']; ?></td>
                        <td><?php echo $flight['passengers']; ?></td>
                                    <td><?php echo date('M j', strtotime($flight['search_time'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                        </tbody>
            </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-plane"></i>
                        <p>No flight searches yet</p>
                    </div>
                <?php endif; ?>
        </div>
            
        <div class="section">
                <div class="section-header">
                    <i class="fas fa-bed"></i>
                    <h3>Recent Hotel Searches</h3>
                </div>
                <?php if (count($hotels) > 0): ?>
                    <table class="data-table">
                        <thead>
                <tr>
                    <th>Destination</th>
                    <th>Check-in</th>
                    <th>Guests</th>
                                <th>Date</th>
                </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($hotels, 0, 5) as $hotel): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($hotel['destination']); ?></td>
                        <td><?php echo $hotel['check_in_date']; ?></td>
                        <td><?php echo $hotel['guests']; ?></td>
                                    <td><?php echo date('M j', strtotime($hotel['search_time'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                        </tbody>
            </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-hotel"></i>
                        <p>No hotel searches yet</p>
                    </div>
                <?php endif; ?>
        </div>
            
        <div class="section">
                <div class="section-header">
                    <i class="fas fa-history"></i>
            <h3>Booking History</h3>
                </div>
                <?php if (count($bookings_list) > 0): ?>
                    <table class="data-table">
                        <thead>
                <tr>
                    <th>Type</th>
                    <th>Provider</th>
                    <th>Price</th>
                                <th>Date</th>
                </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($bookings_list, 0, 5) as $booking): ?>
                    <tr>
                                    <td>
                                        <i class="fas fa-<?php echo $booking['type'] === 'flight' ? 'plane' : 'hotel'; ?>"></i>
                                        <?php echo ucfirst($booking['type']); ?>
                                    </td>
                        <td><?php echo htmlspecialchars($booking['provider']); ?></td>
                        <td>$<?php echo number_format($booking['price'], 2); ?></td>
                                    <td><?php echo date('M j', strtotime($booking['booking_time'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                        </tbody>
            </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-credit-card"></i>
                        <p>No bookings yet</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="quick-actions">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div class="action-buttons">
                    <a href="home.php" class="action-btn">
                        <i class="fas fa-search"></i>
                        New Search
                    </a>
                    <a href="flights.php" class="action-btn">
                        <i class="fas fa-plane"></i>
                        Find Flights
                    </a>
                    <a href="hotels.php" class="action-btn">
                        <i class="fas fa-hotel"></i>
                        Find Hotels
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>