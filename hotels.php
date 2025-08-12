<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $destination = $_POST['destination'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $guests = $_POST['guests'];

    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("INSERT INTO hotel_searches (user_id, destination, check_in_date, check_out_date, guests) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $destination, $check_in_date, $check_out_date, $guests]);
    }

    // Enhanced dummy hotel data with more realistic options
    $hotels = [
        ['name' => 'The Ritz-Carlton', 'provider' => 'Booking.com', 'price' => 450.00, 'rating' => 4.8, 'amenities' => ['Pool', 'Spa', 'Gym', 'WiFi'], 'url' => 'https://booking.com', 'image' => 'luxury-hotel.jpg'],
        ['name' => 'Grand Hyatt', 'provider' => 'Expedia', 'price' => 380.00, 'rating' => 4.6, 'amenities' => ['Pool', 'Restaurant', 'WiFi', 'Parking'], 'url' => 'https://expedia.com', 'image' => 'business-hotel.jpg'],
        ['name' => 'Marriott Downtown', 'provider' => 'Hotels.com', 'price' => 320.00, 'rating' => 4.4, 'amenities' => ['Gym', 'Restaurant', 'WiFi', 'Bar'], 'url' => 'https://hotels.com', 'image' => 'city-hotel.jpg'],
        ['name' => 'Hilton Garden Inn', 'provider' => 'Kayak', 'price' => 200.00, 'rating' => 4.2, 'amenities' => ['Pool', 'WiFi', 'Breakfast', 'Parking'], 'url' => 'https://kayak.com', 'image' => 'garden-hotel.jpg'],
        ['name' => 'Boutique Central Hotel', 'provider' => 'Booking.com', 'price' => 280.00, 'rating' => 4.5, 'amenities' => ['Spa', 'Restaurant', 'WiFi', 'Concierge'], 'url' => 'https://booking.com', 'image' => 'boutique-hotel.jpg'],
        ['name' => 'Executive Suites', 'provider' => 'Agoda', 'price' => 350.00, 'rating' => 4.3, 'amenities' => ['Pool', 'Spa', 'WiFi', 'Kitchen'], 'url' => 'https://agoda.com', 'image' => 'suite-hotel.jpg'],
    ];

    // Apply filters
    $min_price = $_POST['min_price'] ?? 0;
    $max_price = $_POST['max_price'] ?? PHP_INT_MAX;
    $min_rating = $_POST['min_rating'] ?? 0;
    $sort = $_POST['sort'] ?? 'price';

    $hotels = array_filter($hotels, function($hotel) use ($min_price, $max_price, $min_rating) {
        return $hotel['price'] >= $min_price && $hotel['price'] <= $max_price && $hotel['rating'] >= $min_rating;
    });

    if ($sort == 'price') {
        usort($hotels, function($a, $b) { return $a['price'] <=> $b['price']; });
    } elseif ($sort == 'rating') {
        usort($hotels, function($a, $b) { return $b['rating'] <=> $a['rating']; });
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Results - SkyScanner Pro</title>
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
        
        .destination-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            color: #333;
        }
        
        .destination-info i {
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
        
        .hotel-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .hotel-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .hotel-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
        }
        
        .hotel-content {
            display: flex;
            padding: 2rem;
            gap: 2rem;
        }
        
        .hotel-image {
            flex: 0 0 200px;
            height: 150px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-size: 3rem;
        }
        
        .hotel-details {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .hotel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .hotel-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .hotel-rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #FFD700;
        }
        
        .rating-value {
            margin-left: 0.5rem;
            font-weight: 500;
            color: #667eea;
        }
        
        .price-section {
            text-align: right;
        }
        
        .price {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.25rem;
        }
        
        .price-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .provider {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }
        
        .amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .amenity {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .amenity i {
            color: #667eea;
        }
        
        .hotel-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }
        
        .hotel-features {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .feature {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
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
            
            .hotel-content {
                flex-direction: column;
                padding: 1.5rem;
            }
            
            .hotel-image {
                flex: 1;
                height: 120px;
            }
            
            .hotel-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hotel-footer {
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
                <div class="destination-info">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo htmlspecialchars($destination); ?></span>
                </div>
                <div class="dates-info">
                    <i class="fas fa-calendar-check"></i>
                    <span><?php echo $check_in_date; ?></span>
                    <i class="fas fa-arrow-right"></i>
                    <span><?php echo $check_out_date; ?></span>
                </div>
                <div class="guests-info">
                    <i class="fas fa-bed"></i>
                    <span><?php echo $guests; ?> guest<?php echo $guests > 1 ? 's' : ''; ?></span>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="filters">
                <h3><i class="fas fa-filter"></i> Filter Results</h3>
                <form method="POST">
                    <!-- Hidden fields to maintain search parameters -->
                    <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destination); ?>">
                    <input type="hidden" name="check_in_date" value="<?php echo $check_in_date; ?>">
                    <input type="hidden" name="check_out_date" value="<?php echo $check_out_date; ?>">
                    <input type="hidden" name="guests" value="<?php echo $guests; ?>">
                    
                    <div class="filter-group">
                        <label for="min_price">Min Price ($)</label>
                        <input type="number" id="min_price" name="min_price" value="<?php echo $min_price; ?>" min="0">
                    </div>
                    <div class="filter-group">
                        <label for="max_price">Max Price ($)</label>
                        <input type="number" id="max_price" name="max_price" value="<?php echo $max_price == PHP_INT_MAX ? '' : $max_price; ?>">
                    </div>
                    <div class="filter-group">
                        <label for="min_rating">Min Rating</label>
                        <select id="min_rating" name="min_rating">
                            <option value="0" <?php echo $min_rating == 0 ? 'selected' : ''; ?>>Any rating</option>
                            <option value="3" <?php echo $min_rating == 3 ? 'selected' : ''; ?>>3+ stars</option>
                            <option value="4" <?php echo $min_rating == 4 ? 'selected' : ''; ?>>4+ stars</option>
                            <option value="4.5" <?php echo $min_rating >= 4.5 ? 'selected' : ''; ?>>4.5+ stars</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sort">Sort by</label>
                        <select id="sort" name="sort">
                            <option value="price" <?php echo $sort == 'price' ? 'selected' : ''; ?>>Price (Low to High)</option>
                            <option value="rating" <?php echo $sort == 'rating' ? 'selected' : ''; ?>>Rating (High to Low)</option>
                        </select>
                    </div>
                    <button type="submit" class="apply-filters">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                </form>
            </div>

            <div class="results">
                <div class="results-header">
                    <h2><?php echo count($hotels); ?> hotels found</h2>
                </div>

                <?php if (count($hotels) > 0): ?>
                    <?php foreach ($hotels as $hotel): ?>
                        <div class="hotel-card">
                            <div class="hotel-content">
                                <div class="hotel-image">
                                    <i class="fas fa-hotel"></i>
                                </div>
                                <div class="hotel-details">
                                    <div class="hotel-header">
                                        <div>
                                            <div class="hotel-name"><?php echo $hotel['name']; ?></div>
                                            <div class="hotel-rating">
                                                <div class="stars">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star<?php echo $i <= floor($hotel['rating']) ? '' : ($i - 0.5 <= $hotel['rating'] ? '-half-alt' : ' far'); ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <span class="rating-value"><?php echo $hotel['rating']; ?></span>
                                            </div>
                                        </div>
                                        <div class="price-section">
                                            <div class="price">$<?php echo number_format($hotel['price'], 0); ?></div>
                                            <div class="price-label">per night</div>
                                            <div class="provider">via <?php echo $hotel['provider']; ?></div>
                                        </div>
                                    </div>

                                    <div class="amenities">
                                        <?php foreach ($hotel['amenities'] as $amenity): ?>
                                            <div class="amenity">
                                                <i class="fas fa-<?php 
                                                    echo $amenity == 'Pool' ? 'swimming-pool' : 
                                                         ($amenity == 'Spa' ? 'spa' : 
                                                         ($amenity == 'Gym' ? 'dumbbell' : 
                                                         ($amenity == 'WiFi' ? 'wifi' : 
                                                         ($amenity == 'Restaurant' ? 'utensils' : 
                                                         ($amenity == 'Parking' ? 'parking' : 
                                                         ($amenity == 'Bar' ? 'cocktail' : 
                                                         ($amenity == 'Breakfast' ? 'coffee' : 
                                                         ($amenity == 'Concierge' ? 'concierge-bell' : 
                                                         ($amenity == 'Kitchen' ? 'blender' : 'check')))))))));
                                                ?>"></i>
                                                <span><?php echo $amenity; ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="hotel-footer">
                                        <div class="hotel-features">
                                            <div class="feature">Free cancellation</div>
                                            <div class="feature">Book now, pay later</div>
                                        </div>
                                        <form method="POST" action="booking.php" style="display: inline;">
                                            <input type="hidden" name="type" value="hotel">
                                            <input type="hidden" name="name" value="<?php echo $hotel['name']; ?>">
                                            <input type="hidden" name="provider" value="<?php echo $hotel['provider']; ?>">
                                            <input type="hidden" name="price" value="<?php echo $hotel['price']; ?>">
                                            <input type="hidden" name="url" value="<?php echo $hotel['url']; ?>">
                                            <button type="submit" class="book-btn">
                                                Book Now <i class="fas fa-arrow-right"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-hotel"></i>
                        <h3>No hotels found</h3>
                        <p>Try adjusting your filters or search criteria</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="container" style="justify-content: center; align-items: center; min-height: 60vh;">
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Start your hotel search</h3>
                <p><a href="home.php" style="color: white; text-decoration: underline;">Go back to search</a></p>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>