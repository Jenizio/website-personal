<?php
/**
 * Dedicated Project Details Page
 * 
 * Provides an individual case-study landing page for each project,
 * detailing architecture, problem statements, screenshots, and live links.
 */

require_once __DIR__ . '/config/profile.php';
$projectsData = require __DIR__ . '/config/projects_data.php';

// Retrieve project ID from query parameter
$projectId = $_GET['id'] ?? '';
$project = $projectsData[$projectId] ?? null;

// If invalid project ID, fallback to first project or redirect
if (!$project) {
    header('Location: index.php#projects');
    exit;
}

$pageTitle = htmlspecialchars($project['title']) . " | Case Study - " . htmlspecialchars($profile['full_name']);
$statusClass = 'status-' . ($project['status_type'] ?? 'completed');
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Sticky Navbar -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="py-5" style="padding-top: calc(var(--nav-height) + 40px) !important;">
    <div class="container">
        <!-- Breadcrumb / Back Link -->
        <div class="mb-4">
            <a href="index.php#projects" class="btn-secondary-custom btn-sm-custom">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to All Projects</span>
            </a>
        </div>

        <!-- Project Hero Card -->
        <div class="glass-card mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="project-category-badge mb-0"><?= htmlspecialchars($project['category_name']) ?></span>
                        <span class="project-status-tag <?= $statusClass ?>"><?= htmlspecialchars($project['status']) ?></span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($project['title']) ?></h1>
                    <p class="lead text-secondary mb-4"><?= htmlspecialchars($project['description']) ?></p>

                    <!-- Tech Tags -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php foreach ($project['technologies'] as $tech): ?>
                            <span class="tech-pill"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <!-- Action Links -->
                    <div class="d-flex flex-wrap gap-3">
                        <?php if (!empty($project['github_url']) && $project['github_url'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn-secondary-custom">
                                <i class="fa-brands fa-github"></i>
                                <span>Source Code</span>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($project['demo_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn-primary-custom">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                <span>Live Demo</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <img 
                        src="<?= htmlspecialchars($project['image']) ?>" 
                        alt="<?= htmlspecialchars($project['title']) ?> Preview" 
                        class="img-fluid rounded-4 shadow-lg border border-subtle"
                        style="max-height: 280px; width: 100%; object-fit: cover;"
                    >
                </div>
            </div>
        </div>

        <!-- Deep Dive Grid -->
        <div class="row g-4">
            <!-- Left Column: Problem & Objectives -->
            <div class="col-lg-8">
                <!-- Problem Statement -->
                <div class="glass-card mb-4">
                    <h2 class="h5 fw-bold text-cyan mb-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Problem Statement
                    </h2>
                    <p class="text-secondary leading-relaxed mb-0">
                        <?= htmlspecialchars($project['problem_statement']) ?>
                    </p>
                </div>

                <!-- Objectives -->
                <div class="glass-card mb-4">
                    <h2 class="h5 fw-bold text-cyan mb-3">
                        <i class="fa-solid fa-bullseye me-2"></i> Project Objectives
                    </h2>
                    <ul class="text-secondary ps-3 mb-0">
                        <?php foreach ($project['objectives'] as $objective): ?>
                            <li class="mb-2"><?= htmlspecialchars($objective) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Features Highlight -->
                <div class="glass-card mb-4">
                    <h2 class="h5 fw-bold text-cyan mb-3">
                        <i class="fa-solid fa-list-check me-2"></i> Key Features & Capabilities
                    </h2>
                    <ul class="text-secondary ps-3 mb-0">
                        <?php foreach ($project['features'] as $feature): ?>
                            <li class="mb-2"><?= htmlspecialchars($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Challenges & Solutions -->
                <div class="glass-card">
                    <h2 class="h5 fw-bold text-cyan mb-3">
                        <i class="fa-solid fa-wrench me-2"></i> Technical Challenges & Solutions
                    </h2>
                    <div class="p-3 rounded-3 bg-surface-translucent border border-subtle text-secondary">
                        <p class="mb-2"><strong>Challenge:</strong> <?= htmlspecialchars($project['challenges_solutions']['Challenge'] ?? '') ?></p>
                        <p class="mb-0"><strong>Solution:</strong> <?= htmlspecialchars($project['challenges_solutions']['Solution'] ?? '') ?></p>
                    </div>
                </div>
            </div>

            <!-- Right Column: System Architecture & Meta -->
            <div class="col-lg-4">
                <div class="glass-card mb-4">
                    <h3 class="h6 fw-bold text-uppercase font-mono text-cyan mb-3">System Architecture</h3>
                    <p class="text-secondary small leading-relaxed mb-0">
                        <?= htmlspecialchars($project['architecture']) ?>
                    </p>
                </div>

                <div class="glass-card">
                    <h3 class="h6 fw-bold text-uppercase font-mono text-cyan mb-3">Project Metadata</h3>
                    <ul class="d-flex flex-column gap-2 small text-secondary list-unstyled mb-0">
                        <li><strong>Category:</strong> <?= htmlspecialchars($project['category_name']) ?></li>
                        <li><strong>Current Status:</strong> <?= htmlspecialchars($project['status']) ?></li>
                        <li><strong>Core Stack:</strong> <?= implode(', ', $project['technologies']) ?></li>
                    </ul>
                    <div class="mt-4 pt-3 border-top border-subtle">
                        <a href="index.php#contact" class="btn-primary-custom btn-sm-custom w-100">
                            <span>Discuss This Project</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
