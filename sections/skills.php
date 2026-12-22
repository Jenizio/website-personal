<?php
/**
 * Technical Skills Section
 * 
 * Comprehensive inventory of technical competencies across Frontend, Backend,
 * Data & Machine Learning, and Developer Productivity Tools.
 */

$skillsData = require __DIR__ . '/../config/skills_data.php';
?>
<section class="skills-section" id="skills">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-code"></i> // 02. TECHNICAL SKILLS
            </span>
            <h2 class="section-title">Tools, Technologies & <span class="text-gradient">Applied Disciplines</span></h2>
            <p class="section-desc">
                A solid foundation in modern web engineering, relational databases, data analytics, and algorithmic machine learning techniques.
            </p>
        </div>

        <!-- Skills Grid across 4 Domain Cards -->
        <div class="row g-4">
            <?php foreach ($skillsData as $groupKey => $group): ?>
                <div class="col-lg-6 reveal-on-scroll">
                    <div class="skill-category-card">
                        <!-- Category Header -->
                        <div class="category-header">
                            <i class="<?= htmlspecialchars($group['icon']) ?>"></i>
                            <div>
                                <h3 class="category-title"><?= htmlspecialchars($group['category']) ?></h3>
                                <p class="text-muted small mb-0"><?= htmlspecialchars($group['summary']) ?></p>
                            </div>
                        </div>

                        <!-- Skill Items List -->
                        <div class="skill-items-container">
                            <?php foreach ($group['skills'] as $skill): ?>
                                <div class="skill-item-row">
                                    <div class="skill-icon">
                                        <i class="<?= htmlspecialchars($skill['icon']) ?>"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <div class="d-flex align-items-center">
                                                <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
                                                <span class="skill-badge"><?= htmlspecialchars($skill['badge']) ?></span>
                                            </div>
                                            <?php if (!empty($skill['level'])): ?>
                                                <span class="text-muted small font-mono" style="font-size: 0.75rem;">
                                                    <?= htmlspecialchars($skill['level']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="skill-desc mb-0">
                                            <?= htmlspecialchars($skill['desc']) ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Practical Competency Note -->
        <div class="text-center mt-5 reveal-on-scroll">
            <p class="text-muted small">
                <i class="fa-solid fa-circle-info text-cyan me-1"></i>
                Skill proficiencies reflect genuine academic and project experience. Customizable in <code class="font-mono text-cyan">config/skills_data.php</code>.
            </p>
        </div>
    </div>
</section>
