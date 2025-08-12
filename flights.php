<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $departure_date = $_POST['departure_date'];
    $return_date = $_POST['return_date'] ?? null;
    $passengers = $_POST['passengers'];

    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("INSERT INTO flight_searches (user_id, origin, destination, departure_date, return_date, passengers) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $origin, $destination, $departure_date, $return_date, $passengers]);
    }

    // Enhanced dummy flight data with more realistic options
    $flights = [
        ['airline' => 'Emirates', 'provider' => 'Expedia', 'price' => 850.00, 'duration' => '14h 30m', 'stops' => 1, 'departure' => '08:30', 'arrival' => '23:00', 'url' => 'https://expedia.com', 'class' => 'Economy'],
        ['airline' => 'Qatar Airways', 'provider' => 'Kayak', 'price' => 920.00, 'duration' => '13h 45m', 'stops' => 1, 'departure' => '10:15', 'arrival' => '00:00+1', 'url' => 'https://kayak.com', 'class' => 'Economy'],
        ['airline' => 'Turkish Airlines', 'provider' => 'Skyscanner', 'price' => 780.00, 'duration' => '15h 20m', 'stops' => 1, 'departure' => '14:40', 'arrival' => '06:00+1', 'url' => 'https://skyscanner.com', 'class' => 'Economy'],
        ['airline' => 'Lufthansa', 'provider' => 'Momondo', 'price' => 1050.00, 'duration' => '12h 15m', 'stops' => 1, 'departure' => '09:45', 'arrival' => '22:00', 'url' => 'https://momondo.com', 'class' => 'Economy'],
        ['airline' => 'British Airways', 'provider' => 'Expedia', 'price' => 990.00, 'duration' => '13h 00m', 'stops' => 1, 'departure' => '11:20', 'arrival' => '00:20+1', 'url' => 'https://expedia.com', 'class' => 'Economy'],
        ['airline' => 'Air France', 'provider' => 'Kayak', 'price' => 875.00, 'duration' => '14h 10m', 'stops' => 1, 'departure' => '16:30', 'arrival' => '06:40+1', 'url' => 'https://kayak.com', 'class' => 'Economy'],
    ];

    // Apply filters
    $min_price = $_POST['min_price'] ?? 0;
    $max_price = $_POST['max_price'] ?? PHP_INT_MAX;
    $max_stops = $_POST['max_stops'] ?? PHP_INT_MAX;
    $sort = $_POST['sort'] ?? 'price';

    $flights = array_filter($flights, function($flight) use ($min_price, $max_price, $max_stops) {
        return $flight['price'] >= $min_price && $flight['price'] <= $max_price && $flight['stops'] <= $max_stops;
    });

    if ($sort == 'price') {
        usort($flights, function($a, $b) { return $a['price'] <=> $b['price']; });
    } elseif ($sort == 'duration') {
        usort($flights, function($a, $b) { return strcmp($a['duration'], $b['duration']); });
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Results - SkyScanner Pro</title>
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
        
        .search-summary {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            margin: 2rem auto;
            max-width: 1200px;
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }
        
        .search-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .route-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            color: #333;
        }
        
        .route-info i {
            color: #667eea;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem 2rem;
            display: flex;
            gap: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .filters {
            flex: 0 0 300px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            height: fit-content;
            position: sticky;
            top: 120px;
        }
        
        .filters h3 {
            margin-bottom: 1.5rem;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filters h3 i {
            color: #667eea;
        }
        
        .filter-group {
            margin-bottom: 2rem;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }
        
        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .apply-filters {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .apply-filters:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .results {
            flex: 1;
        }
        
        .results-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .results-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .flight-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .flight-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .flight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
        }
        
        .flight-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .airline-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .airline-logo {
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #667eea;
        }
        
        .airline-name {
            font-weight: 600;
            color: #333;
        }
        
        .price-info {
            text-align: right;
        }
        
        .price {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.25rem;
        }
        
        .provider {
            color: #666;
            font-size: 0.9rem;
        }
        
        .flight-details {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 2rem;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .departure,
        .arrival {
            text-align: center;
        }
        
        .time {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .airport {
            color: #666;
            font-size: 0.9rem;
        }
        
        .flight-path {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .duration {
            font-weight: 500;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .path-line {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            margin: 0.5rem 0;
            position: relative;
        }
        
        .path-line::after {
            content: '';
            position: absolute;
            right: -6px;
            top: -4px;
            width: 0;
            height: 0;
            border-left: 8px solid #764ba2;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
        }
        
        .stops {
            color: #666;
            font-size: 0.9rem;
        }
        
        .flight-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .flight-features {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .feature i {
            color: #667eea;
        }
        
        .book-btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .book-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .no-results {
            text-align: center;
            color: white;
            padding: 4rem 2rem;
        }
        
        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                padding: 0 1rem 2rem;
            }
            
            .filters {
                flex: 1;
                position: static;
            }
            
            .search-info {
                justify-content: center;
            }
            
            .flight-details {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .flight-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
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
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <div class="search-summary">
            <div class="search-info">
                <div class="route-info">
                    <i class="fas fa-plane-departure"></i>
                    <span><?php echo htmlspecialchars($origin); ?></span>
                    <i class="fas fa-arrow-right"></i>
                    <span><?php echo htmlspecialchars($destination); ?></span>
                </div>
                <div class="trip-info">
                    <i class="fas fa-calendar"></i>
                    <span><?php echo $departure_date; ?></span>
                    <?php if ($return_date): ?>
                        <i class="fas fa-arrow-right"></i>
                        <span><?php echo $return_date; ?></span>
            <?php endif; ?>
                </div>
                <div class="passenger-info">
                    <i class="fas fa-users"></i>
                    <span><?php echo $passengers; ?> passenger<?php echo $passengers > 1 ? 's' : ''; ?></span>
                </div>
        </div>
    </div>

    <div class="container">
        <div class="filters">
                <h3><i class="fas fa-filter"></i> Filter Results</h3>
            <form method="POST">
                    <!-- Hidden fields to maintain search parameters -->
                <input type="hidden" name="origin" value="<?php echo htmlspecialchars($origin); ?>">
                <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destination); ?>">
                <input type="hidden" name="departure_date" value="<?php echo $departure_date; ?>">
                <input type="hidden" name="return_date" value="<?php echo $return_date; ?>">
                <input type="hidden" name="passengers" value="<?php echo $passengers; ?>">
                    
                    <div class="filter-group">
                    <label for="min_price">Min Price ($)</label>
                        <input type="number" id="min_price" name="min_price" value="<?php echo $min_price; ?>" min="0">
                </div>
                    <div class="filter-group">
                    <label for="max_price">Max Price ($)</label>
                    <input type="number" id="max_price" name="max_price" value="<?php echo $max_price == PHP_INT_MAX ? '' : $max_price; ?>">
                </div>
                    <div class="filter-group">
                    <label for="max_stops">Max Stops</label>
                    <select id="max_stops" name="max_stops">
                            <option value="0" <?php echo $max_stops == 0 ? 'selected' : ''; ?>>Direct flights only</option>
                            <option value="1" <?php echo $max_stops == 1 ? 'selected' : ''; ?>>Up to 1 stop</option>
                            <option value="2" <?php echo $max_stops >= 2 ? 'selected' : ''; ?>>Up to 2 stops</option>
                    </select>
                </div>
                    <div class="filter-group">
                        <label for="sort">Sort by</label>
                    <select id="sort" name="sort">
                            <option value="price" <?php echo $sort == 'price' ? 'selected' : ''; ?>>Price (Low to High)</option>
                        <option value="duration" <?php echo $sort == 'duration' ? 'selected' : ''; ?>>Duration</option>
                    </select>
                </div>
                    <button type="submit" class="apply-filters">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
            </form>
        </div>

        <div class="results">
                <div class="results-header">
                    <h2><?php echo count($flights); ?> flights found</h2>
                </div>

                <?php if (count($flights) > 0): ?>
            <?php foreach ($flights as $flight): ?>
                        <div class="flight-card">
                            <div class="flight-header">
                                <div class="airline-info">
                                    <div class="airline-logo">
                                        <?php echo substr($flight['airline'], 0, 2); ?>
                                    </div>
                                    <div>
                                        <div class="airline-name"><?php echo $flight['airline']; ?></div>
                                        <div class="provider"><?php echo $flight['class']; ?></div>
                                    </div>
                                </div>
                                <div class="price-info">
                                    <div class="price">$<?php echo number_format($flight['price'], 0); ?></div>
                                    <div class="provider">via <?php echo $flight['provider']; ?></div>
                                </div>
                            </div>

                            <div class="flight-details">
                                <div class="departure">
                                    <div class="time"><?php echo $flight['departure']; ?></div>
                                    <div class="airport"><?php echo htmlspecialchars($origin); ?></div>
                                </div>
                                <div class="flight-path">
                                    <div class="duration"><?php echo $flight['duration']; ?></div>
                                    <div class="path-line"></div>
                                    <div class="stops">
                                        <?php echo $flight['stops'] == 0 ? 'Direct' : $flight['stops'] . ' stop' . ($flight['stops'] > 1 ? 's' : ''); ?>
                                    </div>
                                </div>
                                <div class="arrival">
                                    <div class="time"><?php echo $flight['arrival']; ?></div>
                                    <div class="airport"><?php echo htmlspecialchars($destination); ?></div>
                                </div>
                            </div>

                            <div class="flight-footer">
                                <div class="flight-features">
                                    <div class="feature">
                                        <i class="fas fa-suitcase"></i>
                                        <span>Baggage included</span>
                                    </div>
                                    <div class="feature">
                                        <i class="fas fa-utensils"></i>
                                        <span>Meal included</span>
                                    </div>
                                    <div class="feature">
                                        <i class="fas fa-wifi"></i>
                                        <span>WiFi available</span>
                                    </div>
                    </div>
                                <form method="POST" action="booking.php" style="display: inline;">
                                    <input type="hidden" name="type" value="flight">
                                    <input type="hidden" name="name" value="<?php echo $flight['airline']; ?>">
                                    <input type="hidden" name="provider" value="<?php echo $flight['provider']; ?>">
                                    <input type="hidden" name="price" value="<?php echo $flight['price']; ?>">
                                    <input type="hidden" name="url" value="<?php echo $flight['url']; ?>">
                                    <button type="submit" class="book-btn">
                                        Book Now <i class="fas fa-arrow-right"></i>
                                    </button>
                                </form>
                    </div>
                </div>
            <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-plane"></i>
                        <h3>No flights found</h3>
                        <p>Try adjusting your filters or search criteria</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="container" style="justify-content: center; align-items: center; min-height: 60vh;">
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Start your flight search</h3>
                <p><a href="home.php" style="color: white; text-decoration: underline;">Go back to search</a></p>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>