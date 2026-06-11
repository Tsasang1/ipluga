<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iPlug’a | Local Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f3f6f4; 
            font-family: 'Inter', sans-serif;
            color: #2b2b2b;
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }
        
        h1, h2, .premium-serif {
            font-family: 'Playfair Display', Georgia, serif !important;
            letter-spacing: -0.5px;
            color: #162a21; 
        }

        .navbar-custom {
            background-color: #1e382b; 
            border-bottom: 2px solid #162a21;
            padding: 12px 0;
        }
        .navbar-brand img { 
            height: 55px; 
            width: auto; 
            object-fit: contain;
        }
        .nav-link-custom {
            color: #e2e8e5 !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0 15px !important;
            transition: color 0.2s ease;
        }
        .nav-link-custom:hover {
            color: #ffffff !important;
        }
        
        .btn-premium-accent {
            background-color: #a36856 !important;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 0px; 
            padding: 10px 24px !important;
            font-size: 0.9rem;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.2s ease;
        }
        .btn-premium-accent:hover {
            background-color: #855243 !important;
        }

        .btn-premium-sage {
            background-color: #284e3a !important;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 0px; 
            padding: 10px 24px !important;
            font-size: 0.9rem;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.2s ease;
        }
        .btn-premium-sage:hover {
            background-color: #1b3527 !important;
        }

        .navbar-toggler-custom {
            border: 1px solid #e2e8e5 !important;
            padding: 6px 10px;
            border-radius: 0;
        }
        .navbar-toggler-custom .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28226, 232, 229, 1%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }
        
        .main-content { 
            flex: 1; 
            padding-top: 30px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-GA_TRACKING_ID"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      // Registers analytics session routing parameters globally across layout contexts
      gtag('config', 'G-GA_TRACKING_ID');
    </script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="logo.png" alt="iPlug'a Logo">
        </a>
        
        <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link nav-link-custom" href="index.php">Find Shops & Services</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="messages.php">Chats</a></li>
                    
                    <?php if ($_SESSION['role'] == 'seller'): ?>
                        <li class="nav-item"><a class="nav-link nav-link-custom text-white fw-bold" href="seller_dashboard.php">Seller Dashboard</a></li>
                    <?php elseif ($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link nav-link-custom text-warning fw-bold" href="admin_dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link nav-link-custom" href="buyer_bookings.php">My Bookings</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-3">
                        <a class="btn btn-outline-light btn-sm px-3 rounded-0" href="logout.php" style="font-size: 0.85rem;">Logout (<?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['full_name']) ?>)</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="login.php">Login</a></li>
                    <li class="nav-item ms-3"><a class="btn btn-premium-accent text-white shadow-sm" href="register.php">Join iPlug'a</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content">