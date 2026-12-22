<?php
/**
 * Global Navigation Bar
 * 
 * Sticky desktop & mobile responsive navigation with theme toggle,
 * active scroll spy indicators, and quick action buttons.
 */
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$navPrefix = ($currentPage === 'index.php' || empty($currentPage)) ? '' : 'index.php';
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-custom" id="mainNavbar" aria-label="Main navigation">
        <div class="container">
            <!-- Brand Logo / Initials -->
            <a class="nav-brand-logo" href="<?= $navPrefix ?>#hero">
                <span class="logo-badge"><?= htmlspecialchars($profile['initials'] ?? 'ZY') ?></span>
                <span class="logo-text d-none d-sm-inline"><?= htmlspecialchars($profile['short_name'] ?? 'Portfolio') ?></span>
            </a>

            <!-- Right Controls for Mobile: Theme Toggle & Hamburger -->
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button type="button" class="theme-toggle-btn" aria-label="Toggle dark/light theme" title="Toggle theme">
                    <i class="fa-solid fa-sun"></i>
                </button>
                <button class="mobile-nav-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuDrawer" aria-controls="mobileMenuDrawer" aria-label="Open menu">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="collapse navbar-collapse navbar-collapse-desktop justify-content-center" id="navbarDesktopNav">
                <ul class="navbar-nav gap-1">
                    <li class="nav-item">
                        <a class="nav-link-custom active" href="<?= $navPrefix ?>#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#skills">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#experience">Experience</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#activities">Activities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="<?= $navPrefix ?>#contact">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Desktop Action Buttons (Theme Toggle & CV) -->
            <div class="d-none d-lg-flex align-items-center gap-3">
                <button type="button" class="theme-toggle-btn" aria-label="Toggle dark/light theme" title="Toggle theme">
                    <i class="fa-solid fa-sun"></i>
                </button>
                <a href="<?= htmlspecialchars($profile['cv_path']) ?>" class="btn-primary-custom btn-sm-custom" download="Curriculum-Vitae-<?= urlencode($profile['short_name']) ?>.pdf">
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <span>Download CV</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Mobile Drawer Menu (Bootstrap 5 Offcanvas) -->
    <div class="offcanvas offcanvas-end mobile-menu-drawer" tabindex="-1" id="mobileMenuDrawer" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header border-bottom" style="border-color: var(--border-subtle) !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="logo-badge" style="width:32px; height:32px; font-size: 0.85rem;"><?= htmlspecialchars($profile['initials'] ?? 'ZY') ?></span>
                <span class="fw-bold" id="mobileMenuLabel"><?= htmlspecialchars($profile['short_name'] ?? 'Menu') ?></span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
            <ul class="nav flex-column gap-3">
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#hero">
                        <i class="fa-solid fa-house me-2"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#about">
                        <i class="fa-solid fa-user me-2"></i> About Me
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#skills">
                        <i class="fa-solid fa-code me-2"></i> Technical Skills
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#projects">
                        <i class="fa-solid fa-layer-group me-2"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#experience">
                        <i class="fa-solid fa-graduation-cap me-2"></i> Education & Experience
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#activities">
                        <i class="fa-solid fa-award me-2"></i> Activities
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom d-block" href="<?= $navPrefix ?>#contact">
                        <i class="fa-solid fa-envelope me-2"></i> Contact Me
                    </a>
                </li>
            </ul>

            <div class="pt-4 border-top" style="border-color: var(--border-subtle) !important;">
                <a href="<?= htmlspecialchars($profile['cv_path']) ?>" class="btn-primary-custom w-100 mb-3" download>
                    <i class="fa-solid fa-file-arrow-down"></i> Download CV
                </a>
                <div class="d-flex justify-content-center gap-3">
                    <?php if (!empty($profile['github'])): ?>
                        <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="GitHub">
                            <i class="fa-brands fa-github"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($profile['linkedin'])): ?>
                        <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="social-btn" aria-label="Email">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
