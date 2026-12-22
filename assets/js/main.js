/**
 * Portfolio Master JavaScript
 * Core Interactions: Theme Switching, Typewriter, Nav Highlighting,
 * Project Filtering, Modal Details, Contact AJAX & Scroll Animations.
 */

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initNavbar();
    initTypewriter();
    initScrollReveal();
    initProjectFilters();
    initProjectModal();
    initContactForm();
    initBackToTop();
    initCopyEmail();
});

/* ==========================================================================
   1. THEME SWITCHING (DARK / LIGHT)
   ========================================================================== */
function initTheme() {
    const themeToggleBtns = document.querySelectorAll('.theme-toggle-btn');
    const htmlElement = document.documentElement;

    // Check localStorage or default to 'dark'
    const savedTheme = localStorage.getItem('portfolio_theme') || 'dark';
    setTheme(savedTheme);

    themeToggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
            localStorage.setItem('portfolio_theme', newTheme);
        });
    });

    function setTheme(theme) {
        htmlElement.setAttribute('data-theme', theme);
        themeToggleBtns.forEach(btn => {
            const icon = btn.querySelector('i');
            if (icon) {
                if (theme === 'light') {
                    icon.className = 'fa-solid fa-moon';
                    btn.setAttribute('aria-label', 'Switch to Dark Mode');
                    btn.setAttribute('title', 'Switch to Dark Mode');
                } else {
                    icon.className = 'fa-solid fa-sun';
                    btn.setAttribute('aria-label', 'Switch to Light Mode');
                    btn.setAttribute('title', 'Switch to Light Mode');
                }
            }
        });
    }
}

/* ==========================================================================
   2. NAVBAR STICKY & ACTIVE LINK TRACKING
   ========================================================================== */
function initNavbar() {
    const navbar = document.querySelector('.navbar-custom');
    const navLinks = document.querySelectorAll('.nav-link-custom');
    const sections = document.querySelectorAll('section[id]');
    const mobileMenu = document.getElementById('mobileMenuDrawer');

    // Sticky shadow on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Close mobile menu when clicking any nav link
    const mobileLinks = document.querySelectorAll('.mobile-menu-drawer .nav-link-custom');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (mobileMenu && window.bootstrap) {
                const bsOffcanvas = bootstrap.Offcanvas.getInstance(mobileMenu);
                if (bsOffcanvas) bsOffcanvas.hide();
            }
        });
    });

    // IntersectionObserver for active nav state
    const observerOptions = {
        root: null,
        rootMargin: '-20% 0px -70% 0px',
        threshold: 0
    };

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const currentId = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    if (link.getAttribute('href') === `#${currentId}`) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            }
        });
    }, observerOptions);

    sections.forEach(section => sectionObserver.observe(section));
}

/* ==========================================================================
   3. DYNAMIC TYPEWRITER EFFECT
   ========================================================================== */
function initTypewriter() {
    const typewriterElement = document.getElementById('typewriterText');
    if (!typewriterElement) return;

    let roles = ['Computer Science Student', 'Web Developer', 'Data Analyst', 'AI Enthusiast', 'Problem Solver'];
    
    // Read custom roles if passed in data attribute
    const dataRoles = typewriterElement.getAttribute('data-roles');
    if (dataRoles) {
        try {
            roles = JSON.parse(dataRoles);
        } catch (e) {
            console.warn('Failed parsing custom typewriter roles', e);
        }
    }

    let roleIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typingSpeed = 90;

    function type() {
        const currentRole = roles[roleIndex];
        
        if (isDeleting) {
            typewriterElement.textContent = currentRole.substring(0, charIndex - 1);
            charIndex--;
            typingSpeed = 45;
        } else {
            typewriterElement.textContent = currentRole.substring(0, charIndex + 1);
            charIndex++;
            typingSpeed = 90;
        }

        if (!isDeleting && charIndex === currentRole.length) {
            isDeleting = true;
            typingSpeed = 1600; // Pause at end of word
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
            typingSpeed = 400; // Pause before new word
        }

        setTimeout(type, typingSpeed);
    }

    setTimeout(type, 500);
}

/* ==========================================================================
   4. SCROLL REVEAL ANIMATIONS
   ========================================================================== */
function initScrollReveal() {
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if (!revealElements.length) return;

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));
}

/* ==========================================================================
   5. PROJECT CATEGORY FILTERS
   ========================================================================== */
function initProjectFilters() {
    const filterBtns = document.querySelectorAll('.project-filter-btn');
    const projectCards = document.querySelectorAll('.project-grid-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            projectCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 30);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(15px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 250);
                }
            });
        });
    });
}

/* ==========================================================================
   6. PROJECT DETAILS MODAL
   ========================================================================== */
function initProjectModal() {
    const modalElement = document.getElementById('projectDetailsModal');
    if (!modalElement) return;

    const modalTitle = document.getElementById('modalProjectTitle');
    const modalCategory = document.getElementById('modalProjectCategory');
    const modalStatus = document.getElementById('modalProjectStatus');
    const modalImage = document.getElementById('modalProjectImage');
    const modalDesc = document.getElementById('modalProjectDesc');
    const modalProblem = document.getElementById('modalProjectProblem');
    const modalObjectives = document.getElementById('modalProjectObjectives');
    const modalFeatures = document.getElementById('modalProjectFeatures');
    const modalTech = document.getElementById('modalProjectTech');
    const modalChallenges = document.getElementById('modalProjectChallenges');
    const modalGithubBtn = document.getElementById('modalGithubBtn');
    const modalDemoBtn = document.getElementById('modalDemoBtn');

    // Attach click handlers to "View Details" buttons and project cards
    document.querySelectorAll('.open-project-modal-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const projectDataRaw = btn.getAttribute('data-project');
            if (!projectDataRaw) return;

            try {
                const p = JSON.parse(projectDataRaw);

                if (modalTitle) modalTitle.textContent = p.title || 'Project Details';
                if (modalCategory) modalCategory.textContent = p.category_name || '';
                
                if (modalStatus) {
                    modalStatus.textContent = p.status || 'Active';
                    modalStatus.className = 'project-status-tag status-' + (p.status_type || 'completed');
                }

                if (modalImage) {
                    modalImage.src = p.image || '';
                    modalImage.alt = p.title || 'Project Preview';
                }

                if (modalDesc) modalDesc.textContent = p.description || '';
                if (modalProblem) modalProblem.textContent = p.problem_statement || 'N/A';

                // Render Objectives
                if (modalObjectives) {
                    modalObjectives.innerHTML = '';
                    if (Array.isArray(p.objectives) && p.objectives.length > 0) {
                        p.objectives.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item;
                            modalObjectives.appendChild(li);
                        });
                    }
                }

                // Render Features
                if (modalFeatures) {
                    modalFeatures.innerHTML = '';
                    if (Array.isArray(p.features) && p.features.length > 0) {
                        p.features.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item;
                            modalFeatures.appendChild(li);
                        });
                    }
                }

                // Render Technologies
                if (modalTech) {
                    modalTech.innerHTML = '';
                    if (Array.isArray(p.technologies)) {
                        p.technologies.forEach(tech => {
                            const span = document.createElement('span');
                            span.className = 'tech-pill';
                            span.textContent = tech;
                            modalTech.appendChild(span);
                        });
                    }
                }

                // Render Challenges & Solutions
                if (modalChallenges) {
                    if (p.challenges_solutions) {
                        modalChallenges.innerHTML = `
                            <p><strong>Challenge:</strong> ${escapeHtml(p.challenges_solutions.Challenge || '')}</p>
                            <p class="mb-0"><strong>Solution:</strong> ${escapeHtml(p.challenges_solutions.Solution || '')}</p>
                        `;
                    } else {
                        modalChallenges.innerHTML = '<p class="text-muted mb-0">Provided in project documentation.</p>';
                    }
                }

                // GitHub Button state
                if (modalGithubBtn) {
                    if (p.github_url && p.github_url !== '#' && p.github_url.trim() !== '') {
                        modalGithubBtn.href = p.github_url;
                        modalGithubBtn.style.display = 'inline-flex';
                    } else {
                        modalGithubBtn.style.display = 'none';
                    }
                }

                // Demo Button state
                if (modalDemoBtn) {
                    if (p.demo_url && p.demo_url !== '#' && p.demo_url.trim() !== '') {
                        modalDemoBtn.href = p.demo_url;
                        modalDemoBtn.style.display = 'inline-flex';
                    } else {
                        modalDemoBtn.style.display = 'none';
                    }
                }

                // Open Modal via Bootstrap 5 API
                if (window.bootstrap) {
                    const bsModal = new bootstrap.Modal(modalElement);
                    bsModal.show();
                }

            } catch (err) {
                console.error('Error parsing project modal payload:', err);
            }
        });
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/* ==========================================================================
   7. CONTACT FORM SUBMISSION VIA AJAX
   ========================================================================== */
function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    const alertBox = document.getElementById('contactAlertBox');
    const submitBtn = document.getElementById('contactSubmitBtn');
    const originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Send Message';

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Clear existing alert
        if (alertBox) {
            alertBox.style.display = 'none';
            alertBox.className = 'alert-custom';
            alertBox.innerHTML = '';
        }

        // Basic front-end validation
        const fullName = form.querySelector('[name="full_name"]')?.value.trim();
        const email = form.querySelector('[name="email"]')?.value.trim();
        const subject = form.querySelector('[name="subject"]')?.value.trim();
        const message = form.querySelector('[name="message"]')?.value.trim();

        if (!fullName || !email || !subject || !message) {
            showAlert('Please complete all required fields.', 'danger');
            return;
        }

        // Set button loading state
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending message...';
        }

        try {
            const formData = new FormData(form);
            formData.append('is_ajax', '1');

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showAlert(data.message || 'Message sent successfully!', 'success');
                form.reset();
            } else {
                let errorMsg = data.message || 'An error occurred while submitting.';
                if (data.errors && typeof data.errors === 'object') {
                    const errList = Object.values(data.errors).join('<br>');
                    errorMsg += `<br><small class="mt-1 d-block">${errList}</small>`;
                }
                showAlert(errorMsg, 'danger');
            }
        } catch (error) {
            console.error('Submission error:', error);
            showAlert('A network error occurred. Please check your connection or contact directly via email.', 'danger');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }
    });

    function showAlert(msg, type) {
        if (!alertBox) return;
        alertBox.className = `alert-custom alert-${type}-custom`;
        const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-triangle-exclamation';
        alertBox.innerHTML = `<i class="fa-solid ${iconClass}"></i> <div>${msg}</div>`;
        alertBox.style.display = 'flex';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

/* ==========================================================================
   8. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTopBtn');
    if (!backToTopBtn) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });

    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/* ==========================================================================
   9. COPY EMAIL TO CLIPBOARD HELPER
   ========================================================================== */
function initCopyEmail() {
    const copyBtns = document.querySelectorAll('.copy-email-btn');
    copyBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const email = btn.getAttribute('data-email');
            if (!email) return;

            navigator.clipboard.writeText(email).then(() => {
                const originalText = btn.getAttribute('title') || 'Copy Email';
                btn.classList.add('copied');
                
                // Temporary feedback
                const tooltipSpan = document.createElement('span');
                tooltipSpan.className = 'copy-toast';
                tooltipSpan.textContent = 'Copied to clipboard!';
                document.body.appendChild(tooltipSpan);

                const rect = btn.getBoundingClientRect();
                tooltipSpan.style.position = 'fixed';
                tooltipSpan.style.top = `${rect.top - 36}px`;
                tooltipSpan.style.left = `${rect.left + rect.width / 2}px`;
                tooltipSpan.style.transform = 'translateX(-50%)';
                tooltipSpan.style.background = 'rgba(16, 185, 129, 0.9)';
                tooltipSpan.style.color = '#fff';
                tooltipSpan.style.padding = '4px 10px';
                tooltipSpan.style.borderRadius = '6px';
                tooltipSpan.style.fontSize = '12px';
                tooltipSpan.style.zIndex = '9999';
                tooltipSpan.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';

                setTimeout(() => {
                    tooltipSpan.remove();
                }, 2000);
            }).catch(err => {
                console.error('Failed copying email to clipboard:', err);
            });
        });
    });
}
