<?php
/**
 * Global Footer Include
 * 
 * Includes closing footer layout, project details modal markup,
 * back-to-top floating button, and JavaScript scripts.
 */
?>
<footer class="footer-custom">
    <div class="container">
        <div class="row g-4 justify-content-between mb-5">
            <!-- Col 1: Brand & Bio -->
            <div class="col-lg-5">
                <a class="nav-brand-logo mb-3 d-inline-flex" href="#hero">
                    <span class="logo-badge"><?= htmlspecialchars($profile['initials'] ?? 'ZY') ?></span>
                    <span class="logo-text"><?= htmlspecialchars($profile['short_name'] ?? 'Portfolio') ?></span>
                </a>
                <p class="text-secondary small mb-4" style="max-width: 420px;">
                    Computer Science undergraduate passionate about building accessible web systems, practical software solutions, and machine learning models that transform data into actionable value.
                </p>
                <div class="d-flex gap-2">
                    <?php if (!empty($profile['github'])): ?>
                        <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="GitHub" aria-label="GitHub">
                            <i class="fa-brands fa-github"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($profile['linkedin'])): ?>
                        <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="LinkedIn" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="social-btn" title="Email" aria-label="Email">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="col-lg-3 col-6">
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-3">Navigation</h4>
                <ul class="d-flex flex-column gap-2 small">
                    <li><a href="#hero" class="footer-link">Home</a></li>
                    <li><a href="#about" class="footer-link">About Me</a></li>
                    <li><a href="#skills" class="footer-link">Technical Skills</a></li>
                    <li><a href="#projects" class="footer-link">Featured Projects</a></li>
                    <li><a href="#experience" class="footer-link">Experience & Education</a></li>
                    <li><a href="#contact" class="footer-link">Contact</a></li>
                </ul>
            </div>

            <!-- Col 3: Focus Areas -->
            <div class="col-lg-4 col-6">
                <h4 class="h6 fw-bold text-uppercase font-mono text-violet mb-3">Core Domains</h4>
                <ul class="d-flex flex-column gap-2 small text-secondary">
                    <li><i class="fa-solid fa-angle-right text-cyan me-1"></i> Web Application Engineering</li>
                    <li><i class="fa-solid fa-angle-right text-cyan me-1"></i> Relational Database Design</li>
                    <li><i class="fa-solid fa-angle-right text-cyan me-1"></i> Machine Learning Classifiers</li>
                    <li><i class="fa-solid fa-angle-right text-cyan me-1"></i> Natural Language Processing</li>
                    <li><i class="fa-solid fa-angle-right text-cyan me-1"></i> Data Analytics & Reporting</li>
                </ul>
            </div>
        </div>

        <!-- Copyright & Credits Sub-footer -->
        <div class="pt-4 border-top d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-secondary small" style="border-color: var(--border-subtle) !important;">
            <div>
                &copy; <?= date('Y') ?> <?= htmlspecialchars($profile['full_name']) ?>. All rights reserved.
            </div>
            <div>
                Designed and developed with passion by <span class="text-primary-emphasis fw-semibold"><?= htmlspecialchars($profile['full_name']) ?></span>.
            </div>
        </div>
    </div>
</footer>

<!-- Project Details Modal -->
<div class="modal fade modal-custom" id="projectDetailsModal" tabindex="-1" aria-labelledby="modalProjectTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex flex-column">
                    <span class="project-category-badge mb-1" id="modalProjectCategory">Project Category</span>
                    <h3 class="h4 fw-bold modal-title mb-0" id="modalProjectTitle">Project Title</h3>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="modalProjectStatus" class="project-status-tag status-completed">Completed</span>
                    <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body">
                <!-- Preview Image -->
                <div class="rounded-3 overflow-hidden mb-4 border border-subtle">
                    <img id="modalProjectImage" src="" alt="Project Image" class="w-100" style="max-height: 380px; object-fit: cover;">
                </div>

                <!-- Project Overview -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Project Overview</h4>
                <p id="modalProjectDesc" class="text-secondary mb-4"></p>

                <!-- Problem Statement -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Problem Statement</h4>
                <p id="modalProjectProblem" class="text-secondary mb-4"></p>

                <!-- Objectives -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Key Objectives</h4>
                <ul id="modalProjectObjectives" class="text-secondary small mb-4" style="padding-left: 20px;"></ul>

                <!-- Key Features -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Implemented Features</h4>
                <ul id="modalProjectFeatures" class="text-secondary small mb-4" style="padding-left: 20px;"></ul>

                <!-- Challenges & Solutions -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Challenges & Technical Solutions</h4>
                <div id="modalProjectChallenges" class="p-3 rounded-3 bg-surface-translucent border border-subtle text-secondary small mb-4"></div>

                <!-- Technologies Used -->
                <h4 class="h6 fw-bold text-uppercase font-mono text-cyan mb-2">Technologies Used</h4>
                <div id="modalProjectTech" class="d-flex flex-wrap gap-2 mb-2"></div>
            </div>

            <div class="modal-footer border-top" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2 w-100 justify-content-between">
                    <button type="button" class="btn-secondary-custom btn-sm-custom" data-bs-dismiss="modal">Close</button>
                    <div class="d-flex gap-2">
                        <a id="modalGithubBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-secondary-custom btn-sm-custom">
                            <i class="fa-brands fa-github"></i> Repository
                        </a>
                        <a id="modalDemoBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-primary-custom btn-sm-custom">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Live Demo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Back to Top Button -->
<button type="button" class="back-to-top-btn" id="backToTopBtn" aria-label="Back to top" title="Back to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- Bootstrap 5 JS Bundle CDN with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Portfolio Master JavaScript -->
<script src="assets/js/main.js"></script>
</body>
</html>
