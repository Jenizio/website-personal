<?php
/**
 * About Me Section
 * 
 * Overview of academic background, engineering values, and core domain focus areas.
 * Features 3 highlight cards and an education fact sheet.
 */
?>
<section class="about-section" id="about">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-terminal"></i> // 01. ABOUT ME
            </span>
            <h2 class="section-title">Driven by Curiosity, <span class="text-gradient">Grounded in Fundamentals</span></h2>
            <p class="section-desc">
                Bridging software development, database engineering, and machine learning to build intuitive, practical digital solutions.
            </p>
        </div>

        <!-- Narrative & Quick Bio -->
        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6 reveal-on-scroll">
                <div class="glass-card h-100">
                    <h3 class="h4 fw-bold mb-3 text-cyan">
                        <i class="fa-solid fa-compass me-2"></i> My Academic Journey
                    </h3>
                    <p class="text-secondary mb-3">
                        <?= htmlspecialchars($profile['about_story']['p1']) ?>
                    </p>
                    <p class="text-secondary mb-3">
                        <?= htmlspecialchars($profile['about_story']['p2']) ?>
                    </p>
                    <p class="text-secondary mb-0">
                        <?= htmlspecialchars($profile['about_story']['p3']) ?>
                    </p>
                </div>
            </div>

            <!-- Quick Profile Facts Grid -->
            <div class="col-lg-6 reveal-on-scroll">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="fact-item">
                            <i class="fa-solid fa-graduation-cap fact-icon"></i>
                            <div>
                                <div class="fact-label">Degree</div>
                                <div class="fact-val"><?= htmlspecialchars($profile['education']['degree']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="fact-item">
                            <i class="fa-solid fa-building-columns fact-icon"></i>
                            <div>
                                <div class="fact-label">Institution</div>
                                <div class="fact-val"><?= htmlspecialchars($profile['education']['institution']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="fact-item">
                            <i class="fa-solid fa-location-dot fact-icon"></i>
                            <div>
                                <div class="fact-label">Location</div>
                                <div class="fact-val"><?= htmlspecialchars($profile['location']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="fact-item">
                            <i class="fa-solid fa-code-branch fact-icon"></i>
                            <div>
                                <div class="fact-label">Specialization</div>
                                <div class="fact-val"><?= htmlspecialchars($profile['education']['focus']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="fact-item" style="background: rgba(59, 130, 246, 0.05); border-color: rgba(59, 130, 246, 0.2);">
                            <i class="fa-solid fa-lightbulb fact-icon text-cyan"></i>
                            <div>
                                <div class="fact-label text-cyan">Development Philosophy</div>
                                <div class="fact-val" style="font-weight: 400; font-size: 0.88rem; line-height: 1.5;">
                                    "Writing readable, maintainable code and solving real problems through structured thinking and continuous experimentation."
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Highlight Cards -->
        <div class="row g-4">
            <!-- Card 1: Web Development -->
            <div class="col-md-4 reveal-on-scroll">
                <div class="glass-card highlight-card">
                    <div class="highlight-icon-box">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h3 class="highlight-title">Web Development</h3>
                    <p class="highlight-desc">
                        Designing responsive frontends and resilient backend architectures using semantic HTML5, CSS3, JavaScript, PHP, and CodeIgniter 4. Focused on fast load times, clean component design, and secure database interactions.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge bg-secondary-subtle text-secondary small font-mono">HTML • CSS • JS • PHP • MySQL</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Data & Analytics -->
            <div class="col-md-4 reveal-on-scroll">
                <div class="glass-card highlight-card">
                    <div class="highlight-icon-box">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <h3 class="highlight-title">Data & Analytics</h3>
                    <p class="highlight-desc">
                        Transforming messy datasets into structured, actionable insights. Applying statistical analysis, data cleaning pipelines, and visual dashboards to uncover trends and inform decision-making.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge bg-secondary-subtle text-secondary small font-mono">Python • Excel • SQL • EDA</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: AI-Assisted Development -->
            <div class="col-md-4 reveal-on-scroll">
                <div class="glass-card highlight-card">
                    <div class="highlight-icon-box">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h3 class="highlight-title">AI-Assisted Development</h3>
                    <p class="highlight-desc">
                        Exploring machine learning algorithms such as Decision Trees and Naive Bayes, natural language processing with TF-IDF, and leveraging modern AI workflows to accelerate development and problem-solving.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge bg-secondary-subtle text-secondary small font-mono">Decision Tree • TF-IDF • Naive Bayes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
