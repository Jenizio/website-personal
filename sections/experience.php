<?php
/**
 * Experience & Education Section
 * 
 * Vertical timeline chronicling academic milestones and professional exposure.
 * Configured with authentic entries and clearly marked editable placeholders.
 */

$experienceData = require __DIR__ . '/../config/experience_data.php';
?>
<section class="timeline-section" id="experience">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-graduation-cap"></i> // 04. EXPERIENCE & EDUCATION
            </span>
            <h2 class="section-title">Academic Foundation & <span class="text-gradient">Experience</span></h2>
            <p class="section-desc">
                Educational background and practical training developing technological skills, software architectures, and collaborative engineering.
            </p>
        </div>

        <div class="row g-5">
            <!-- Left Column: Education Timeline -->
            <div class="col-lg-6">
                <h3 class="h4 fw-bold mb-4 d-flex align-items-center gap-2 reveal-on-scroll">
                    <i class="fa-solid fa-building-columns text-cyan"></i>
                    <span>Formal Education</span>
                </h3>

                <div class="timeline-container">
                    <?php foreach ($experienceData['education'] as $edu): ?>
                        <div class="timeline-item reveal-on-scroll">
                            <div class="timeline-dot">
                                <i class="<?= htmlspecialchars($edu['icon']) ?>"></i>
                            </div>
                            <div class="timeline-content-card">
                                <span class="timeline-period-badge"><?= htmlspecialchars($edu['period']) ?></span>
                                <h4 class="timeline-role"><?= htmlspecialchars($edu['degree']) ?></h4>
                                <div class="timeline-org">
                                    <i class="fa-solid fa-location-dot small text-muted"></i>
                                    <span><?= htmlspecialchars($edu['institution']) ?> &bull; <?= htmlspecialchars($edu['location']) ?></span>
                                </div>
                                <p class="text-secondary small mb-3"><?= htmlspecialchars($edu['summary']) ?></p>
                                
                                <ul class="timeline-responsibilities mb-0">
                                    <?php foreach ($edu['highlights'] as $item): ?>
                                        <li><?= htmlspecialchars($item) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column: Professional & Practical Experience -->
            <div class="col-lg-6">
                <h3 class="h4 fw-bold mb-4 d-flex align-items-center gap-2 reveal-on-scroll">
                    <i class="fa-solid fa-briefcase text-violet"></i>
                    <span>Professional Exposure & Training</span>
                </h3>

                <div class="timeline-container">
                    <?php foreach ($experienceData['experience'] as $exp): ?>
                        <?php if (!empty($exp['is_visible'])): ?>
                            <div class="timeline-item reveal-on-scroll">
                                <div class="timeline-dot" style="border-color: var(--accent-secondary); color: var(--accent-secondary); box-shadow: 0 0 10px rgba(139, 92, 246, 0.3);">
                                    <i class="<?= htmlspecialchars($exp['icon']) ?>"></i>
                                </div>
                                <div class="timeline-content-card">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="timeline-period-badge" style="color: var(--accent-secondary);"><?= htmlspecialchars($exp['period']) ?></span>
                                        <span class="badge bg-secondary-subtle text-secondary small font-mono"><?= htmlspecialchars($exp['type']) ?></span>
                                    </div>
                                    
                                    <h4 class="timeline-role"><?= htmlspecialchars($exp['role']) ?></h4>
                                    <div class="timeline-org">
                                        <i class="fa-solid fa-building small text-muted"></i>
                                        <span><?= htmlspecialchars($exp['organization']) ?> &bull; <?= htmlspecialchars($exp['location']) ?></span>
                                    </div>
                                    
                                    <p class="text-secondary small mb-3"><?= htmlspecialchars($exp['summary']) ?></p>

                                    <ul class="timeline-responsibilities mb-3">
                                        <?php foreach ($exp['responsibilities'] as $resp): ?>
                                            <li><?= htmlspecialchars($resp) ?></li>
                                        <?php endforeach; ?>
                                    </ul>

                                    <?php if (!empty($exp['note'])): ?>
                                        <div class="p-2 rounded bg-surface-translucent border border-subtle small text-muted font-mono" style="font-size: 0.76rem;">
                                            <i class="fa-solid fa-pen-to-square text-cyan me-1"></i> <?= htmlspecialchars($exp['note']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
