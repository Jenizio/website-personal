<?php
/**
 * Hero Section
 * 
 * First-screen impression with high-contrast typography, interactive typewriter roles,
 * floating tech badges, avatar display, and quick calls to action.
 */
?>
<section class="hero-section" id="hero">
    <!-- Ambient Backdrop Glows -->
    <div class="ambient-glow-1" aria-hidden="true"></div>
    <div class="ambient-glow-2" aria-hidden="true"></div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <!-- Left Column: Narrative & Calls to Action -->
            <div class="col-lg-7 text-center text-lg-start">
                <!-- Status Badge -->
                <div class="hero-status-pill reveal-on-scroll">
                    <span class="status-pulse-dot" aria-hidden="true"></span>
                    <span><?= htmlspecialchars($profile['status_badge'] ?? 'Open to Opportunities') ?></span>
                </div>

                <!-- Main Headline -->
                <h1 class="hero-title reveal-on-scroll">
                    Building Digital Experiences <br class="d-none d-sm-inline">
                    <span class="text-gradient">That Make an Impact.</span>
                </h1>

                <!-- Dynamic Typewriter Role Switcher -->
                <div class="hero-typewriter-wrapper reveal-on-scroll">
                    <span>I am a </span>
                    <span id="typewriterText" class="text-cyan font-mono" data-roles='<?= json_encode($profile['typewriter_roles'] ?? []) ?>'></span>
                    <span class="typewriter-cursor">|</span>
                </div>

                <!-- Intro Summary -->
                <p class="hero-lead reveal-on-scroll">
                    <?= htmlspecialchars($profile['hero_intro']) ?>
                </p>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3 mb-4 reveal-on-scroll">
                    <a href="#projects" class="btn-primary-custom">
                        <span>Explore My Projects</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?= htmlspecialchars($profile['cv_path']) ?>" class="btn-secondary-custom" download="Curriculum-Vitae-<?= urlencode($profile['short_name']) ?>.pdf">
                        <i class="fa-solid fa-file-arrow-down"></i>
                        <span>Download CV</span>
                    </a>
                </div>

                <!-- Social Profiles & Quick Contact -->
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3 reveal-on-scroll">
                    <span class="text-muted small font-mono">Connect:</span>
                    <?php if (!empty($profile['github'])): ?>
                        <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="GitHub Profile" aria-label="GitHub">
                            <i class="fa-brands fa-github"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($profile['linkedin'])): ?>
                        <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="LinkedIn Profile" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="social-btn" title="Send Email" aria-label="Send Email">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                    <button type="button" class="social-btn copy-email-btn" data-email="<?= htmlspecialchars($profile['email']) ?>" title="Copy Email Address" aria-label="Copy Email Address">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
            </div>

            <!-- Right Column: Avatar Composition & Floating Badges -->
            <div class="col-lg-5">
                <div class="hero-visual-wrapper reveal-on-scroll">
                    <!-- Main Avatar Frame -->
                    <div class="hero-avatar-frame">
                        <img 
                            src="<?= htmlspecialchars($profile['avatar_image']) ?>" 
                            alt="<?= htmlspecialchars($profile['full_name']) ?> Portrait" 
                            class="hero-avatar-img"
                            loading="eager"
                        >
                    </div>

                    <!-- Floating Technology Badges -->
                    <div class="floating-badge badge-php" title="PHP 8+">
                        <i class="fa-brands fa-php"></i>
                        <span>PHP</span>
                    </div>

                    <div class="floating-badge badge-js" title="Modern JavaScript ES6+">
                        <i class="fa-brands fa-js"></i>
                        <span>JavaScript</span>
                    </div>

                    <div class="floating-badge badge-mysql" title="MySQL Relational Database">
                        <i class="fa-solid fa-database"></i>
                        <span>MySQL</span>
                    </div>

                    <div class="floating-badge badge-python" title="Python Data Science & ML">
                        <i class="fa-brands fa-python"></i>
                        <span>Python</span>
                    </div>

                    <div class="floating-badge badge-git" title="Git Version Control">
                        <i class="fa-brands fa-git-alt"></i>
                        <span>Git</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
