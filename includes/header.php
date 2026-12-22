<?php
/**
 * Global Header Include
 * 
 * Sets up HTML5 doctype, SEO meta tags, Google Fonts, stylesheets,
 * and initializes CSRF security tokens.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Load profile configurations
$profile = require_once __DIR__ . '/../config/profile.php';

// Safe variables
$pageTitle = htmlspecialchars($profile['full_name']) . " | " . htmlspecialchars($profile['professional_title']);
$metaDescription = "Portfolio of " . htmlspecialchars($profile['full_name']) . " - Computer Science student specializing in Web Development, Data Analysis, and AI-assisted software development in Dili, Timor-Leste.";
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Primary SEO Metadata -->
    <title><?= $pageTitle ?></title>
    <meta name="title" content="<?= $pageTitle ?>">
    <meta name="description" content="<?= $metaDescription ?>">
    <meta name="author" content="<?= htmlspecialchars($profile['full_name']) ?>">
    <meta name="robots" content="index, follow">
    <meta name="keywords" content="Web Developer, Computer Science, Data Analysis, Machine Learning, Timor-Leste, DIT, PHP, CodeIgniter, Python, Portfolio">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $pageTitle ?>">
    <meta property="og:description" content="<?= $metaDescription ?>">
    <meta property="og:image" content="<?= htmlspecialchars($profile['avatar_image']) ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?= $pageTitle ?>">
    <meta property="twitter:description" content="<?= $metaDescription ?>">
    <meta property="twitter:image" content="<?= htmlspecialchars($profile['avatar_image']) ?>">

    <!-- Favicon (SVG Initial Badge) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='25' fill='%233B82F6'/><text x='50%' y='55%' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='48' font-weight='bold' fill='white'><?= htmlspecialchars($profile['initials']) ?></text></svg>">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Font Awesome 6 Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Portfolio Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
