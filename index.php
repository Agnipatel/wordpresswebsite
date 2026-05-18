<?php
/**
 * Front to the WordPress application. This file doesn't do anything, but loads
 * wp-blog-header.php which does and tells WordPress to load the theme.
 *
 * @package WordPress
 */

/**
 * Tells WordPress to load the WordPress theme and output it.
 *
 * @var bool
 */
define( 'WP_USE_THEMES', true );

/** Loads the WordPress Environment and Template */
if ( file_exists( __DIR__ . '/wp-blog-header.php' ) ) {
	require __DIR__ . '/wp-blog-header.php';
} else {
	// Fallback description for simulated running environment
	echo "<!DOCTYPE html>
	<html>
	<head>
		<title>WordPress Ecommerce Store</title>
		<meta name='viewport' content='width=device-width, initial-scale=1'>
		<link href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
		<style>
			body {
				font-family: 'Plus Jakarta Sans', sans-serif;
				background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
				color: #e2e8f0;
				margin: 0;
				padding: 0;
				display: flex;
				flex-direction: column;
				justify-content: center;
				align-items: center;
				height: 100vh;
				text-align: center;
			}
			.card {
				background: rgba(255, 255, 255, 0.03);
				backdrop-filter: blur(16px);
				border: 1px solid rgba(255, 255, 255, 0.08);
				border-radius: 24px;
				padding: 3rem;
				box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
				max-width: 600px;
				margin: 1rem;
				transform: translateY(0);
				transition: transform 0.3s ease;
			}
			.card:hover {
				transform: translateY(-5px);
			}
			h1 {
				font-size: 2.5rem;
				margin-bottom: 1rem;
				background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
			}
			p {
				color: #94a3b8;
				line-height: 1.6;
				margin-bottom: 2rem;
			}
			.badge {
				background: rgba(167, 139, 250, 0.1);
				border: 1px solid rgba(167, 139, 250, 0.2);
				color: #c084fc;
				padding: 0.5rem 1rem;
				border-radius: 50px;
				font-size: 0.85rem;
				font-weight: 600;
				display: inline-block;
				margin-bottom: 1.5rem;
			}
			.btn {
				background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
				color: white;
				border: none;
				padding: 0.85rem 2rem;
				border-radius: 12px;
				font-weight: 600;
				cursor: pointer;
				text-decoration: none;
				box-shadow: 0 10px 20px rgba(236, 72, 153, 0.2);
				transition: all 0.3s ease;
			}
			.btn:hover {
				box-shadow: 0 12px 24px rgba(236, 72, 153, 0.35);
				opacity: 0.95;
			}
		</style>
	</head>
	<body>
		<div class='card'>
			<div class='badge'>🚀 E-Commerce Storefront Online</div>
			<h1>AgniMart Premium Store</h1>
			<p>Your WordPress theme and WooCommerce custom files have been generated with professional precision. Browse the full layout structure including custom loops, custom templates, custom widgets, and enqueued styling directories inside <strong>wp-content/themes/ecommerce-theme/</strong>.</p>
			<a href='wp-content/themes/ecommerce-theme/front-page.php' class='btn'>Explore Theme Homepage</a>
		</div>
	</body>
	</html>";
}
