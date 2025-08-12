<?php
require 'db.php';

if (!isset($_SESSION['booking'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$booking = $_SESSION['booking'];
unset($_SESSION['booking']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - SkyScanner Pro</title>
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
            max-width: 800px;
            margin: 3rem auto;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .confirmation-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }
        
        .confirmation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #28a745, #20c997);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 15px 35px rgba(40, 167, 69, 0.4);
            animation: pulse 2s infinite;
        }
        
        .success-icon i {
            font-size: 3rem;
            color: white;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 15px 35px rgba(40, 167, 69, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 20px 45px rgba(40, 167, 69, 0.6);
            }
        }
        
        .confirmation-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .confirmation-header p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }
        
        .booking-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .booking-details h3 {
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .booking-details h3 i {
            color: #667eea;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            font-weight: 600;
            font-size: 1.1rem;
            color: #667eea;
        }
        
        .detail-label {
            color: #666;
            font-weight: 500;
        }
        
        .detail-value {
            color: #333;
            font-weight: 600;
        }
        
        .next-steps {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .next-steps h3 {
            color: #667eea;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .steps-list {
            list-style: none;
            text-align: left;
        }
        
        .steps-list li {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #555;
        }
        
        .steps-list li i {
            color: #667eea;
            margin-top: 0.25rem;
            font-size: 1.1rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
        }
        
        .btn {
            padding: 1rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }
        
        .booking-id {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            padding: 1rem;
            margin: 2rem 0;
            border-left: 4px solid #667eea;
        }
        
        .booking-id-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        .booking-id-value {
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            font-weight: 600;
            color: #667eea;
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 2rem auto;
                padding: 1rem;
            }
            
            .confirmation-card {
                padding: 2rem;
            }
            
            .confirmation-header h1 {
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
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <div class="confirmation-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <div class="confirmation-header">
                <h1>Booking Confirmed!</h1>
                <p>Your reservation has been successfully processed</p>
            </div>
            
            <div class="booking-id">
                <div class="booking-id-label">Booking Reference</div>
                <div class="booking-id-value"><?php echo strtoupper(uniqid('SKY')); ?></div>
            </div>
            
            <div class="booking-details">
                <h3>
                    <i class="fas fa-<?php echo $booking['type'] === 'flight' ? 'plane' : 'hotel'; ?>"></i>
                    Booking Details
                </h3>
                <div class="detail-row">
                    <span class="detail-label">Type:</span>
                    <span class="detail-value"><?php echo ucfirst($booking['type']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Service:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Provider:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['provider']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value">$<?php echo number_format($booking['price'], 2); ?></span>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>
                    <i class="fas fa-list-check"></i>
                    What's Next?
                </h3>
                <ul class="steps-list">
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>Check your email for confirmation details and e-tickets</span>
                    </li>
                    <li>
                        <i class="fas fa-mobile-alt"></i>
                        <span>Save your booking reference for future reference</span>
                    </li>
                    <li>
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo $booking['type'] === 'flight' ? 'Arrive at the airport 2 hours before departure' : 'Check-in starts at 3:00 PM on your arrival date'; ?></span>
                    </li>
                    <li>
                        <i class="fas fa-id-card"></i>
                        <span>Don't forget to bring valid identification documents</span>
                    </li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="<?php echo $booking['url']; ?>" target="_blank" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i>
                    View on <?php echo $booking['provider']; ?>
                </a>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-tachometer-alt"></i>
                    Go to Dashboard
                </a>
                <a href="home.php" class="btn btn-secondary">
                    <i class="fas fa-search"></i>
                    New Search
                </a>
            </div>
        </div>
    </div>
</body>
</html>