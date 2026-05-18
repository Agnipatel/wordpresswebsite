<?php
/**
 * WordPress Administration Bootstrap
 *
 * @package WordPress
 * @subpackage Administration
 */

define( 'WP_ADMIN', true );

/** Load wp-config.php if present */
if ( file_exists( dirname( __DIR__ ) . '/wp-config.php' ) ) {
	require_once dirname( __DIR__ ) . '/wp-config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordPress Administrative Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0b0f19;
            color: #e2e8f0;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: #111827;
            border-right: 1px solid #1f2937;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #a78bfa 0%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        .nav-item {
            color: #9ca3af;
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-item:hover, .nav-item.active {
            color: white;
            background: rgba(99, 102, 241, 0.15);
        }
        .main-content {
            flex: 1;
            padding: 3rem;
            max-width: 1000px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }
        h1 {
            font-size: 2rem;
            margin: 0;
            font-weight: 700;
        }
        .btn {
            background: #6366f1;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
            transition: all 0.2s ease;
        }
        .btn:hover {
            opacity: 0.95;
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin: 0 0 1rem 0;
            color: #94a3b8;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .card .value {
            font-size: 2.25rem;
            font-weight: 800;
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">WordPress Admin</div>
        <a href="#" class="nav-item active">Dashboard</a>
        <a href="../wp-content/themes/ecommerce-theme/front-page.php" class="nav-item">Visit Site</a>
        <a href="#" class="nav-item">WooCommerce Products</a>
        <a href="#" class="nav-item">Theme Settings</a>
    </div>
    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <a href="../index.php" class="btn">View Store</a>
        </div>
        <div class="grid">
            <div class="card">
                <h3>Theme Engine</h3>
                <div class="value">ecommerce-theme</div>
            </div>
            <div class="card">
                <h3>WooCommerce Status</h3>
                <div class="value">Ready</div>
            </div>
            <div class="card">
                <h3>Database Engine</h3>
                <div class="value"><?php echo DB_NAME; ?></div>
            </div>
        </div>
    </div>
</body>
</html>
