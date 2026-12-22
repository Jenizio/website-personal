<?php
/**
 * Main Portfolio Entry Point
 * 
 * Orchestrates modular page sections, configuration loading,
 * and semantic HTML structure.
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="mainContent">
    <!-- 1. Hero Section -->
    <?php require_once __DIR__ . '/sections/hero.php'; ?>

    <!-- 2. About Me Section -->
    <?php require_once __DIR__ . '/sections/about.php'; ?>

    <!-- 3. Technical Skills Section -->
    <?php require_once __DIR__ . '/sections/skills.php'; ?>

    <!-- 4. Featured Projects Section -->
    <?php require_once __DIR__ . '/sections/projects.php'; ?>

    <!-- 5. Experience & Education Timeline -->
    <?php require_once __DIR__ . '/sections/experience.php'; ?>

    <!-- 6. Achievements & Activities -->
    <?php require_once __DIR__ . '/sections/activities.php'; ?>

    <!-- 7. Contact Section -->
    <?php require_once __DIR__ . '/sections/contact.php'; ?>
</main>

<?php 
require_once __DIR__ . '/includes/footer.php'; 
?>
