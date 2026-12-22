<?php
/**
 * Achievements & Activities Section
 * 
 * Showcases technical demonstrations, workshops, academic initiatives,
 * and competitive participation with honest and editable entries.
 */

$experienceData = require __DIR__ . '/../config/experience_data.php';
$activities = $experienceData['activities'] ?? [];
?>
<section class="activities-section" id="activities">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-award"></i> // 05. INITIATIVES & ACTIVITIES
            </span>
            <h2 class="section-title">Workshops, Demos & <span class="text-gradient">Continuous Learning</span></h2>
            <p class="section-desc">
                Engaging in collaborative software exhibitions, technical demonstrations, and continuous skill refinement.
            </p>
        </div>

        <!-- Activities Grid -->
        <div class="row g-4">
            <?php foreach ($activities as $act): ?>
                <div class="col-lg-3 col-md-6 reveal-on-scroll">
                    <div class="activity-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="activity-icon-wrap">
                                <i class="<?= htmlspecialchars($act['icon']) ?>"></i>
                            </div>
                            <span class="badge bg-secondary-subtle text-secondary small font-mono">
                                <?= htmlspecialchars($act['badge']) ?>
                            </span>
                        </div>

                        <span class="text-cyan small font-mono text-uppercase mb-1">
                            <?= htmlspecialchars($act['category']) ?>
                        </span>

                        <h3 class="h5 fw-bold mb-2">
                            <?= htmlspecialchars($act['title']) ?>
                        </h3>

                        <div class="text-muted small mb-3">
                            <i class="fa-regular fa-calendar-days me-1"></i> <?= htmlspecialchars($act['date']) ?>
                        </div>

                        <p class="text-secondary small mb-4 flex-grow-1">
                            <?= htmlspecialchars($act['description']) ?>
                        </p>

                        <div class="d-flex flex-wrap gap-1 mt-auto pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                            <?php foreach ($act['tags'] as $tag): ?>
                                <span class="badge bg-dark-subtle text-muted small font-mono"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 reveal-on-scroll">
            <p class="text-muted small">
                <i class="fa-solid fa-pen-nib text-cyan me-1"></i> 
                All activities and achievements are customizable in <code class="font-mono text-cyan">config/experience_data.php</code>.
            </p>
        </div>
    </div>
</section>
