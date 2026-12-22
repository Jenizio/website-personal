<?php
/**
 * Featured Projects Section
 * 
 * Interactive showcase with category filtering, detailed modal viewer,
 * technology badges, and authentic project status indicators.
 */

$projectsData = require __DIR__ . '/../config/projects_data.php';
?>
<section class="projects-section" id="projects">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-layer-group"></i> // 03. FEATURED WORK
            </span>
            <h2 class="section-title">Selected Projects & <span class="text-gradient">Applied Systems</span></h2>
            <p class="section-desc">
                Real-world web applications, machine learning prototypes, and data analytics tools engineered with clean code and practical impact.
            </p>
        </div>

        <!-- Filter Tabs -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 reveal-on-scroll">
            <button type="button" class="project-filter-btn active" data-filter="all">All Projects</button>
            <button type="button" class="project-filter-btn" data-filter="ml">Machine Learning & AI</button>
            <button type="button" class="project-filter-btn" data-filter="data">Data Analysis & NLP</button>
            <button type="button" class="project-filter-btn" data-filter="web">Web Development</button>
        </div>

        <!-- Project Cards Grid -->
        <div class="row g-4" id="projectsGrid">
            <?php foreach ($projectsData as $projectId => $project): ?>
                <?php 
                    $jsonPayload = htmlspecialchars(json_encode($project), ENT_QUOTES, 'UTF-8');
                    $statusClass = 'status-' . ($project['status_type'] ?? 'completed');
                ?>
                <div class="col-lg-4 col-md-6 project-grid-item" data-category="<?= htmlspecialchars($project['category']) ?>">
                    <div class="project-card reveal-on-scroll">
                        <!-- Card Thumbnail -->
                        <div class="project-thumbnail-wrapper">
                            <img 
                                src="<?= htmlspecialchars($project['image']) ?>" 
                                alt="<?= htmlspecialchars($project['title']) ?> Screenshot" 
                                class="project-thumbnail-img"
                                loading="lazy"
                            >
                            <!-- Project Status Tag -->
                            <span class="project-status-tag <?= $statusClass ?>">
                                <?= htmlspecialchars($project['status']) ?>
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="project-body">
                            <span class="project-category-badge">
                                <?= htmlspecialchars($project['category_name']) ?>
                            </span>
                            
                            <h3 class="project-title">
                                <a href="project-details.php?id=<?= urlencode($projectId) ?>" class="text-reset">
                                    <?= htmlspecialchars($project['title']) ?>
                                </a>
                            </h3>

                            <p class="project-desc">
                                <?= htmlspecialchars($project['description']) ?>
                            </p>

                            <!-- Tech Pills -->
                            <div class="project-tech-pills">
                                <?php foreach ($project['technologies'] as $tech): ?>
                                    <span class="tech-pill"><?= htmlspecialchars($tech) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <!-- Card Action Buttons -->
                            <div class="project-actions mt-auto">
                                <button 
                                    type="button" 
                                    class="btn-primary-custom btn-sm-custom flex-grow-1 open-project-modal-btn" 
                                    data-project="<?= $jsonPayload ?>"
                                >
                                    <i class="fa-solid fa-circle-info"></i> View Details
                                </button>

                                <?php if (!empty($project['github_url']) && $project['github_url'] !== '#'): ?>
                                    <a 
                                        href="<?= htmlspecialchars($project['github_url']) ?>" 
                                        target="_blank" 
                                        rel="noopener noreferrer" 
                                        class="social-btn" 
                                        title="View Source on GitHub"
                                        aria-label="View Source on GitHub"
                                    >
                                        <i class="fa-brands fa-github"></i>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
                                    <a 
                                        href="<?= htmlspecialchars($project['demo_url']) ?>" 
                                        target="_blank" 
                                        rel="noopener noreferrer" 
                                        class="social-btn" 
                                        title="Live Demo"
                                        aria-label="Live Demo"
                                    >
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5 reveal-on-scroll">
            <p class="text-secondary small">
                Looking for more project architectures or code implementations? Check out my 
                <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="text-cyan text-decoration-underline">GitHub profile</a>.
            </p>
        </div>
    </div>
</section>
