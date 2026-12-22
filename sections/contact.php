<?php
/**
 * Contact Section
 * 
 * Direct communication channel featuring contact metadata, location,
 * copy-email utility, and a secure AJAX-enabled contact form.
 */

$flashMessage = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
?>
<section class="contact-section" id="contact">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-label">
                <i class="fa-solid fa-paper-plane"></i> // 06. CONTACT
            </span>
            <h2 class="section-title">Have a Project in Mind? <span class="text-gradient">Let's Build Something Great.</span></h2>
            <p class="section-desc">
                Whether you have an inquiry, an internship opportunity, a freelance project, or just want to discuss software and machine learning, my inbox is always open.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Left Column: Contact Information & Socials -->
            <div class="col-lg-5 reveal-on-scroll">
                <div class="contact-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="h4 fw-bold mb-4">Contact Information</h3>
                        <p class="text-secondary mb-4">
                            Feel free to reach out directly through the form or using the direct contact channels below. I typically respond within 24–48 hours.
                        </p>

                        <!-- Direct Email -->
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="contact-item-label">Direct Email</div>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="contact-item-val text-decoration-none">
                                        <?= htmlspecialchars($profile['email']) ?>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-email-btn py-0 px-2" data-email="<?= htmlspecialchars($profile['email']) ?>" title="Copy to clipboard">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <div class="contact-item-label">Based In</div>
                                <div class="contact-item-val"><?= htmlspecialchars($profile['location']) ?></div>
                            </div>
                        </div>

                        <!-- Academic Base -->
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fa-solid fa-university"></i>
                            </div>
                            <div>
                                <div class="contact-item-label">Education Base</div>
                                <div class="contact-item-val"><?= htmlspecialchars($profile['education']['institution']) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Channels Strip -->
                    <div class="pt-4 mt-4 border-top" style="border-color: var(--border-subtle) !important;">
                        <span class="text-muted small font-mono d-block mb-3">Connect on Social Platforms:</span>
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
                            <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="social-btn" title="Send Email" aria-label="Send Email">
                                <i class="fa-solid fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Contact Form -->
            <div class="col-lg-7 reveal-on-scroll">
                <div class="contact-card">
                    <h3 class="h4 fw-bold mb-2">Send a Direct Message</h3>
                    <p class="text-secondary small mb-4">
                        All submissions are validated and securely processed through PHP with MySQL storage.
                    </p>

                    <!-- Alert message container (for AJAX and Flash POST) -->
                    <div id="contactAlertBox" class="alert-custom" style="<?= $flashMessage ? '' : 'display: none;' ?>">
                        <?php if ($flashMessage): ?>
                            <?php if ($flashMessage['success']): ?>
                                <div class="alert-custom alert-success-custom w-100">
                                    <i class="fa-solid fa-check-circle"></i>
                                    <div><?= htmlspecialchars($flashMessage['message']) ?></div>
                                </div>
                            <?php else: ?>
                                <div class="alert-custom alert-danger-custom w-100">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <div><?= htmlspecialchars($flashMessage['message']) ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Contact Form -->
                    <form action="actions/contact-submit.php" method="POST" id="contactForm" novalidate>
                        <!-- CSRF Security Token -->
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                        <!-- Honeypot Anti-Spam Trap (Hidden from real users) -->
                        <div style="display: none;" aria-hidden="true">
                            <label for="website_hp">Leave this field blank</label>
                            <input type="text" name="website_hp" id="website_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="full_name" class="form-label-custom">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control-custom" 
                                    id="full_name" 
                                    name="full_name" 
                                    placeholder="Your Name" 
                                    required 
                                    maxlength="150"
                                >
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label-custom">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    class="form-control-custom" 
                                    id="email" 
                                    name="email" 
                                    placeholder="name@example.com" 
                                    required 
                                    maxlength="191"
                                >
                            </div>

                            <!-- Subject -->
                            <div class="col-12">
                                <label for="subject" class="form-label-custom">
                                    Subject <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control-custom" 
                                    id="subject" 
                                    name="subject" 
                                    placeholder="Project Inquiry / Job Opportunity / Collaboration" 
                                    required 
                                    maxlength="255"
                                >
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label for="message" class="form-label-custom">
                                    Message <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    class="form-control-custom" 
                                    id="message" 
                                    name="message" 
                                    placeholder="Write your message here..." 
                                    required 
                                    maxlength="5000"
                                ></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary-custom w-100" id="contactSubmitBtn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Send Message</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
