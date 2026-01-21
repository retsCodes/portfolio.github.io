// ==================== GLOBAL VARIABLES ====================
let scrollPosition = 0;
let isScrolling = false;
let cursorX = 0;
let cursorY = 0;
let typingTextIndex = 0;
let typingCharIndex = 0;
let isDeleting = false;
let isTypingPaused = false;
let particles = [];

// Typing texts with About&nbsp;Me included
const typingTexts = [
    "Full-Stack Developer",
    "Game Enthusiast",
    "Creative Coder",
    "Problem Solver",
    "About&nbsp;Me",
    "IT Student",
    "Digital Artist"
];

// ==================== DOM ELEMENTS ====================
const elements = {
    nav: document.querySelector('.navbar'),
    navToggle: document.getElementById('navToggle'),
    navMenu: document.getElementById('navbarNav'),
    themeToggle: document.getElementById('themeToggle'),
    backToTop: document.getElementById('backToTop'),
    cursorFollower: document.querySelector('.cursor-follower'),
    currentYear: document.getElementById('currentYear'),
    typingElement: document.getElementById('typingText'),
    particlesContainer: document.getElementById('particles'),
    readMoreBtn: document.getElementById('readMoreBtn'),
    moreAboutText: document.getElementById('moreAboutText'),
    aboutTextContent: document.getElementById('aboutTextContent'),
    contactForm: document.getElementById('contactForm'),
    filterBtns: document.querySelectorAll('.filter-btn'),
    projectCards: document.querySelectorAll('.project-card')
};

// ==================== INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', () => {
    initializeCustomCursor();
    initializeThemeToggle();
    initializeMobileMenu();
    initializeScrollEffects();
    initializeAnimations();
    initializeForm();
    initializeTypingEffect();
    initializeParticles();
    initializeTextEffects();
    initializeCounters();
    initializeProjectFilter();
    updateCopyrightYear();
    
    // Start animation observer
    setTimeout(initializeIntersectionObserver, 1000);
    
    // Add mouse trail effect
    initializeMouseTrail();
    
    // Add floating text effect
    initializeFloatingText();
});

// ==================== TYPING EFFECT ====================
function initializeTypingEffect() {
    if (!elements.typingElement) {
        // Create typing element if it doesn't exist
        const heroSubtitle = document.querySelector('.hero-subtitle');
        if (heroSubtitle) {
            const typingContainer = document.createElement('div');
            typingContainer.className = 'typing-container mt-3';
            typingContainer.innerHTML = `
                <span class="typing-static">I'm a </span>
                <span class="typing-text" id="typingText"></span>
                <span class="typing-cursor">|</span>
            `;
            heroSubtitle.after(typingContainer);
            elements.typingElement = document.getElementById('typingText');
        }
    }
    
    if (elements.typingElement) {
        setTimeout(typeWriter, 1000);
    }
}

function typeWriter() {
    if (isTypingPaused) return;
    
    const currentText = typingTexts[typingTextIndex];
    const typingSpeed = isDeleting ? 50 : 100;
    const pauseTime = isDeleting ? 500 : 1500;
    
    if (isDeleting) {
        typingCharIndex--;
        elements.typingElement.innerHTML = currentText.substring(0, typingCharIndex);
        
        if (typingCharIndex === 0) {
            isDeleting = false;
            typingTextIndex = (typingTextIndex + 1) % typingTexts.length;
            setTimeout(typeWriter, pauseTime);
            return;
        }
    } else {
        typingCharIndex++;
        elements.typingElement.innerHTML = currentText.substring(0, typingCharIndex);
        
        if (typingCharIndex === currentText.length) {
            isDeleting = true;
            setTimeout(typeWriter, pauseTime);
            return;
        }
    }
    
    setTimeout(typeWriter, typingSpeed);
}

// ==================== PARTICLE SYSTEM ====================
function initializeParticles() {
    if (!elements.particlesContainer) return;
    
    const particleCount = 50;
    
    for (let i = 0; i < particleCount; i++) {
        createParticle();
    }
    
    animateParticles();
}

function createParticle() {
    const particle = document.createElement('div');
    particle.className = 'particle';
    
    const size = Math.random() * 5 + 2;
    const posX = Math.random() * 100;
    const posY = Math.random() * 100;
    
    particle.style.width = `${size}px`;
    particle.style.height = `${size}px`;
    particle.style.left = `${posX}%`;
    particle.style.top = `${posY}%`;
    particle.style.background = Math.random() > 0.5 ? 'var(--primary)' : 'var(--secondary)';
    particle.style.opacity = Math.random() * 0.5 + 0.2;
    
    particles.push({
        element: particle,
        x: posX,
        y: posY,
        speedX: (Math.random() - 0.5) * 0.5,
        speedY: (Math.random() - 0.5) * 0.5,
        size: size
    });
    
    elements.particlesContainer.appendChild(particle);
}

function animateParticles() {
    particles.forEach(particle => {
        particle.x += particle.speedX;
        particle.y += particle.speedY;
        
        // Bounce off edges
        if (particle.x < 0 || particle.x > 100) particle.speedX *= -1;
        if (particle.y < 0 || particle.y > 100) particle.speedY *= -1;
        
        particle.element.style.left = `${particle.x}%`;
        particle.element.style.top = `${particle.y}%`;
        
        // Pulsing effect
        const pulse = Math.sin(Date.now() * 0.001 + particle.x) * 0.5 + 0.5;
        particle.element.style.opacity = particle.size === 2 ? pulse * 0.3 : pulse * 0.5;
    });
    
    requestAnimationFrame(animateParticles);
}

// ==================== TEXT EFFECTS ====================
function initializeTextEffects() {
    // Add hover effect to "About&nbsp;Me" in scrolling text
    const textItems = document.querySelectorAll('.text-item');
    textItems.forEach(item => {
        const text = item.innerHTML;
        const updatedText = text.replace(/About&nbsp;Me/g, 
            '<span class="highlight-text">About&nbsp;Me</span>');
        item.innerHTML = updatedText;
    });
    
    // Initialize read more button
    if (elements.readMoreBtn && elements.moreAboutText) {
        elements.readMoreBtn.addEventListener('click', function() {
            const isExpanded = elements.moreAboutText.style.display === 'block';
            elements.moreAboutText.style.display = isExpanded ? 'none' : 'block';
            this.textContent = isExpanded ? 'Read More' : 'Read Less';
            this.classList.toggle('active');
        });
    }
}

// ==================== COUNTER ANIMATION ====================
function initializeCounters() {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const increment = target / 100;
        let current = 0;
        
        const updateCounter = () => {
            if (current < target) {
                current += increment;
                counter.textContent = Math.ceil(current);
                setTimeout(updateCounter, 20);
            } else {
                counter.textContent = target;
            }
        };
        
        // Start counter when in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCounter();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(counter);
    });
}

// ==================== PROJECT FILTER ====================
function initializeProjectFilter() {
    if (!elements.filterBtns.length || !elements.projectCards.length) return;
    
    elements.filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            elements.filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            // Filter projects
            elements.projectCards.forEach(card => {
                const category = card.getAttribute('data-category');
                
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

// ==================== CUSTOM CURSOR ====================
function initializeCustomCursor() {
    document.addEventListener('mousemove', (e) => {
        cursorX = e.clientX;
        cursorY = e.clientY;
        
        // Update cursor position with smooth transition
        if (elements.cursorFollower) {
            elements.cursorFollower.style.left = cursorX + 'px';
            elements.cursorFollower.style.top = cursorY + 'px';
        }
    });
    
    // Add hover effect to interactive elements
    const interactiveElements = document.querySelectorAll('a, button, .project-card, .about-card, .card');
    
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => {
            if (elements.cursorFollower) {
                elements.cursorFollower.classList.add('hover');
            }
        });
        
        el.addEventListener('mouseleave', () => {
            if (elements.cursorFollower) {
                elements.cursorFollower.classList.remove('hover');
            }
        });
    });
}

// ==================== MOUSE TRAIL EFFECT ====================
function initializeMouseTrail() {
    const trail = [];
    const trailLength = 10;
    
    for (let i = 0; i < trailLength; i++) {
        const dot = document.createElement('div');
        dot.className = 'mouse-trail-dot';
        dot.style.position = 'fixed';
        dot.style.width = '10px';
        dot.style.height = '10px';
        dot.style.background = 'var(--primary)';
        dot.style.borderRadius = '50%';
        dot.style.pointerEvents = 'none';
        dot.style.zIndex = '9998';
        dot.style.opacity = '0';
        dot.style.transition = 'opacity 0.3s, transform 0.3s';
        document.body.appendChild(dot);
        trail.push(dot);
    }
    
    let trailIndex = 0;
    
    document.addEventListener('mousemove', (e) => {
        const dot = trail[trailIndex];
        dot.style.left = e.clientX - 5 + 'px';
        dot.style.top = e.clientY - 5 + 'px';
        dot.style.opacity = '0.3';
        dot.style.transform = 'scale(1)';
        
        setTimeout(() => {
            dot.style.opacity = '0';
            dot.style.transform = 'scale(0)';
        }, 300);
        
        trailIndex = (trailIndex + 1) % trailLength;
    });
}

// ==================== FLOATING TEXT EFFECT ====================
function initializeFloatingText() {
    // Add floating effect to section titles
    const sectionTitles = document.querySelectorAll('.section-title');
    
    sectionTitles.forEach(title => {
        const text = title.textContent;
        title.innerHTML = '';
        
        text.split('').forEach((char, i) => {
            const span = document.createElement('span');
            span.textContent = char;
            span.style.display = 'inline-block';
            span.style.animation = `floatChar 3s ease-in-out infinite ${i * 0.1}s`;
            title.appendChild(span);
        });
    });
    
    // Add CSS for floating animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes floatChar {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(5deg); }
        }
    `;
    document.head.appendChild(style);
}

// ==================== THEME TOGGLE ====================
function initializeThemeToggle() {
    const savedTheme = localStorage.getItem('theme') || 'dark';
    
    if (savedTheme === 'light') {
        document.body.classList.add('light-mode');
        if (elements.themeToggle) {
            elements.themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
    }
    
    if (elements.themeToggle) {
        elements.themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            
            if (document.body.classList.contains('light-mode')) {
                localStorage.setItem('theme', 'light');
                elements.themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                localStorage.setItem('theme', 'dark');
                elements.themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            }
        });
    }
}

// ==================== MOBILE MENU ====================
function initializeMobileMenu() {
    if (elements.navToggle && elements.navMenu) {
        elements.navToggle.addEventListener('click', () => {
            elements.navMenu.classList.toggle('show');
            elements.navToggle.innerHTML = elements.navMenu.classList.contains('show') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.navbar') && elements.navMenu.classList.contains('show')) {
                elements.navMenu.classList.remove('show');
                elements.navToggle.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
        
        // Close menu when clicking a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                elements.navMenu.classList.remove('show');
                elements.navToggle.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
    }
}

// ==================== SCROLL EFFECTS ====================
function initializeScrollEffects() {
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        scrollPosition = window.scrollY;
        
        // Navbar background
        if (elements.nav) {
            if (scrollPosition > 100) {
                elements.nav.classList.add('scrolled');
            } else {
                elements.nav.classList.remove('scrolled');
            }
        }
        
        // Back to top button
        if (elements.backToTop) {
            if (scrollPosition > 500) {
                elements.backToTop.classList.add('visible');
            } else {
                elements.backToTop.classList.remove('visible');
            }
        }
        
        // Parallax effects
        updateParallaxEffects();
        
        // Update active nav link
        updateActiveNavLink();
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerHeight = elements.nav ? elements.nav.offsetHeight : 0;
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Back to top functionality
    if (elements.backToTop) {
        elements.backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// ==================== UPDATE ACTIVE NAV LINK ====================
function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        const headerHeight = elements.nav ? elements.nav.offsetHeight : 0;
        
        if (scrollPosition >= sectionTop - headerHeight - 100 &&
            scrollPosition < sectionTop + sectionHeight - headerHeight) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
}

// ==================== PARALLAX EFFECTS ====================
function updateParallaxEffects() {
    const parallaxElements = document.querySelectorAll('[data-scroll="parallax"]');
    
    parallaxElements.forEach(element => {
        const speed = element.dataset.speed || 0.5;
        const yPos = -(scrollPosition * speed);
        element.style.transform = `translateY(${yPos}px)`;
    });
}

// ==================== INTERSECTION OBSERVER ====================
function initializeIntersectionObserver() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const delay = element.dataset.delay || 0;
                
                setTimeout(() => {
                    element.classList.add('in-view');
                    
                    // Special handling for text split animation
                    if (element.dataset.scroll === 'text-split') {
                        const textElement = element.querySelector('.title-text');
                        if (textElement) {
                            const text = textElement.textContent;
                            textElement.innerHTML = '';
                            
                            text.split('').forEach((char, index) => {
                                const span = document.createElement('span');
                                span.textContent = char === ' ' ? '&nbsp;' : char;
                                span.style.transitionDelay = `${index * 0.05}s`;
                                textElement.appendChild(span);
                            });
                            
                            // Trigger animation
                            setTimeout(() => {
                                textElement.classList.add('animated');
                            }, 100);
                        }
                    }
                    
                    // Special handling for progress animation
                    if (element.dataset.scroll === 'progress') {
                        const progressBar = element.querySelector('.progress-bar');
                        const width = element.dataset.width || '100%';
                        if (progressBar) {
                            setTimeout(() => {
                                progressBar.style.width = width;
                            }, 300);
                        }
                    }
                    
                    // Special handling for counter animation
                    if (element.dataset.scroll === 'counter') {
                        const counter = element.querySelector('.counter');
                        if (counter) {
                            // Counter animation is handled separately
                        }
                    }
                    
                }, delay * 1000);
            }
        });
    }, observerOptions);
    
    // Observe all scroll-triggered elements
    document.querySelectorAll('[data-scroll]').forEach(el => {
        observer.observe(el);
    });
}

// ==================== ANIMATIONS ====================
function initializeAnimations() {
    // Floating elements animation
    const floatElements = document.querySelectorAll('[data-scroll="float"]');
    floatElements.forEach((element, index) => {
        const delay = element.dataset.delay || 0;
        element.style.animationDelay = `${delay}s`;
    });
    
    // Code line animation
    const codeLines = document.querySelectorAll('[data-scroll="code-line"]');
    codeLines.forEach((line, index) => {
        const delay = line.dataset.delay || 0;
        line.style.animationDelay = `${delay}s`;
        line.style.left = `${Math.random() * 100}%`;
        line.style.width = `${Math.random() * 50 + 10}%`;
    });
}

// ==================== FORM HANDLING ====================
function initializeForm() {
    if (elements.contactForm) {
        elements.contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(elements.contactForm);
            const data = Object.fromEntries(formData);
            
            // Simulate form submission
            const submitBtn = elements.contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.querySelector('span').textContent;
            const originalHTML = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                // Show success message
                showNotification('Message sent successfully! I\'ll get back to you soon.', 'success');
                
                // Reset form
                elements.contactForm.reset();
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
            }, 1500);
        });
    }
    
    // Disable project buttons (as requested)
    document.querySelectorAll('.btn.disabled').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            showNotification('This feature is currently disabled in the demo.', 'info');
        });
    });
}

// ==================== NOTIFICATION SYSTEM ====================
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
        <span>${message}</span>
        <button class="notification-close"><i class="fas fa-times"></i></button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? 'var(--primary)' : 'var(--accent)'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        box-shadow: var(--shadow);
    `;
    
    // Add close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    });
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Add notification animation styles
const notificationStyles = document.createElement('style');
notificationStyles.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(notificationStyles);

// ==================== UTILITY FUNCTIONS ====================
function updateCopyrightYear() {
    if (elements.currentYear) {
        elements.currentYear.textContent = new Date().getFullYear();
    }
}

// ==================== KEYBOARD SHORTCUTS ====================
document.addEventListener('keydown', (e) => {
    // Toggle theme with Ctrl+T
    if (e.ctrlKey && e.key === 't') {
        e.preventDefault();
        if (elements.themeToggle) {
            elements.themeToggle.click();
        }
    }
    
    // Navigate sections with arrow keys
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        scrollToNextSection();
    }
    
    if (e.key === 'ArrowUp') {
        e.preventDefault();
        scrollToPreviousSection();
    }
    
    // Toggle typing effect with Ctrl+P
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        isTypingPaused = !isTypingPaused;
        if (!isTypingPaused) {
            typeWriter();
        }
    }
});

function scrollToNextSection() {
    const sections = document.querySelectorAll('section');
    const currentScroll = window.scrollY;
    
    for (let i = 0; i < sections.length; i++) {
        const section = sections[i];
        if (section.offsetTop > currentScroll + 100) {
            window.scrollTo({
                top: section.offsetTop - (elements.nav ? elements.nav.offsetHeight : 0),
                behavior: 'smooth'
            });
            break;
        }
    }
}

function scrollToPreviousSection() {
    const sections = Array.from(document.querySelectorAll('section')).reverse();
    const currentScroll = window.scrollY;
    
    for (let i = 0; i < sections.length; i++) {
        const section = sections[i];
        if (section.offsetTop < currentScroll - 100) {
            window.scrollTo({
                top: section.offsetTop - (elements.nav ? elements.nav.offsetHeight : 0),
                behavior: 'smooth'
            });
            break;
        }
    }
}

// ==================== RESIZE HANDLER ====================
window.addEventListener('resize', () => {
    // Update any responsive elements here
});

// ==================== LOADING ANIMATIONS ====================
window.addEventListener('load', () => {
    // Add any final load animations here
    document.body.style.opacity = '1';
    document.body.style.transition = 'opacity 0.5s ease';
});