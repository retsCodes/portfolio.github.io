<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>retsCodes | Creative Developer</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@300;400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>👨‍💻</text></svg>">
    
    <style>
        /* Quick inline styles for immediate visual */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a0a14;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        .loader {
            width: 60px;
            height: 60px;
            border: 4px solid #8a2be2;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a href="#home" class="navbar-brand nav-logo">rets<span class="logo-highlight">Codes</span></a>
            
            <button class="navbar-toggler nav-toggle" type="button" id="navToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto nav-menu">
                    <li class="nav-item">
                        <a href="#home" class="nav-link active"><span>Home</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#about" class="nav-link"><span>About</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#projects" class="nav-link"><span>Projects</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#skills" class="nav-link"><span>Skills</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="#contact" class="nav-link"><span>Contact</span></a>
                    </li>
                </ul>
                
                <div class="nav-theme ms-3">
                    <button class="theme-toggle btn" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title mb-4">
                            <span class="title-word title-word-1">Creative</span>
                            <span class="title-word title-word-2">Developer</span>
                            <span class="title-word title-word-3">&</span>
                            <span class="title-word title-word-4">Designer</span>
                        </h1>
                        
                        <p class="hero-subtitle mb-4" data-scroll="opacity">
                            Crafting digital experiences with code, creativity, and passion
                        </p>
                        
                        <!-- Typing Effect Container -->
                        <div class="typing-container mb-4">
                            <span class="typing-static">I'm a </span>
                            <span class="typing-text" id="typingText"></span>
                            <span class="typing-cursor">|</span>
                        </div>
                        
                        <div class="hero-buttons" data-scroll="slide-up">
                            <a href="#projects" class="btn btn-primary btn-lg me-3">
                                <span>Explore Work</span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="#contact" class="btn btn-outline-light btn-lg">
                                <span>Say Hello</span>
                            </a>
                        </div>
                        
                        <!-- Social Links -->
                        <div class="hero-social mt-5">
                            <a href="https://github.com/retsCodes" class="social-icon me-3">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="#" class="social-icon me-3">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="social-icon me-3">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://discord.com/users/455276155621081098" class="social-icon">
                                <i class="fab fa-discord"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="hero-visual position-relative">
                        <div class="floating-elements">
                            <div class="float-element element-1" data-scroll="float">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="float-element element-2" data-scroll="float" data-delay="0.2">
                                <i class="fas fa-gamepad"></i>
                            </div>
                            <div class="float-element element-3" data-scroll="float" data-delay="0.4">
                                <i class="fas fa-paint-brush"></i>
                            </div>
                            <div class="float-element element-4" data-scroll="float" data-delay="0.6">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                        </div>
                        
                        <div class="hero-image-container">
                            <div class="image-frame" data-scroll="scale">
                                <div class="image-placeholder">
                                    <div class="image-fallback">
                                        <i class="fas fa-user"></i>
                                    </div>
                                </div>
                                <div class="image-glow"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scrolling Text Effect -->
        <div class="scrolling-text" data-scroll="text-reveal">
            <div class="text-track">
                <span class="text-item">• full-stack developer • game enthusiast • creative coder • About&nbsp;Me • problem solver •</span>
                <span class="text-item">• full-stack developer • game enthusiast • creative coder • About&nbsp;Me • problem solver •</span>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="scroll-indicator" data-scroll="opacity">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <span>Scroll to explore</span>
        </div>
        
        <!-- Particle Container -->
        <div id="particles"></div>
    </section>

    <!-- About Section -->
    <section id="about" class="about py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title mb-3" data-scroll="text-split">
                    <span class="title-text">About&nbsp;Me</span>
                </h2>
                <div class="section-subtitle" data-scroll="opacity">The mind behind the code</div>
            </div>
            
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-text" data-scroll="slide-right">
                        <p class="intro-text fs-5 mb-4">Hello! I'm <strong>retsCodes</strong>, a passionate IT student currently in my 3rd year, dedicated to creating beautiful, functional digital experiences.</p>
                        
                        <div class="about-content" id="aboutTextContent">
                            <p>I specialize in full-stack web development with a keen interest in game design and creative coding. My journey began with curiosity and has evolved into a passion for solving complex problems through elegant code.</p>
                            
                            <p>When I'm not coding, you can find me exploring new technologies, contributing to open-source projects, or experimenting with game development in Unity.</p>
                            
                            <div class="mt-4">
                                <button class="btn btn-outline-primary" id="readMoreBtn">Read More</button>
                            </div>
                            
                            <div id="moreAboutText" style="display: none;">
                                <p class="mt-3">My approach to development combines technical expertise with creative thinking. I believe that great digital experiences should not only function flawlessly but also delight users and solve real problems.</p>
                                
                                <p>Currently, I'm diving deeper into game development with C# and Unity, while also exploring machine learning with Python. I'm always excited to collaborate on interesting projects!</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="about-cards">
                        <div class="row g-4">
                            <div class="col-md-6" data-scroll="card">
                                <div class="about-card h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <h3>Education</h3>
                                    <p>3rd Year IT Student specializing in software development and game design.</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6" data-scroll="card" data-delay="0.1">
                                <div class="about-card h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-rocket"></i>
                                    </div>
                                    <h3>Mission</h3>
                                    <p>Merge technical skills with creative vision to build memorable digital experiences.</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6" data-scroll="card" data-delay="0.2">
                                <div class="about-card h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <h3>Passion</h3>
                                    <p>Game development, creative coding, and exploring new technologies.</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6" data-scroll="card" data-delay="0.3">
                                <div class="about-card h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-bullseye"></i>
                                    </div>
                                    <h3>Goals</h3>
                                    <p>Build innovative web & game applications that make a positive impact.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Counter -->
            <div class="row mt-5 pt-5">
                <div class="col-md-3 col-6 text-center" data-scroll="counter">
                    <div class="stat-counter">
                        <h3 class="counter" data-target="8">0</h3>
                        <p>Projects Completed</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center" data-scroll="counter" data-delay="0.1">
                    <div class="stat-counter">
                        <h3 class="counter" data-target="3">0</h3>
                        <p>Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center" data-scroll="counter" data-delay="0.2">
                    <div class="stat-counter">
                        <h3 class="counter" data-target="4">0</h3>
                        <p>Ongoing Projects</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center" data-scroll="counter" data-delay="0.3">
                    <div class="stat-counter">
                        <h3 class="counter" data-target="100">0</h3>
                        <p>Coffee Cups</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title mb-3" data-scroll="text-split">
                    <span class="title-text">Featured Projects</span>
                </h2>
                <div class="section-subtitle" data-scroll="opacity">Showcasing my development work</div>
            </div>
            
            <!-- Project Filter -->
            <!--<div class="row mb-5">
                <div class="col-12">
                    <div class="project-filter text-center">
                        <button class="btn btn-outline-primary filter-btn active" data-filter="all">All</button>
                        <button class="btn btn-outline-primary filter-btn" data-filter="web">Web Dev</button>
                        <button class="btn btn-outline-primary filter-btn" data-filter="game">Games</button>
                        <button class="btn btn-outline-primary filter-btn" data-filter="tool">Tools</button>
                    </div>
                </div>
            </div>-->
            
            <!-- Projects Grid -->
            <div class="row g-4 projects-grid">
                <!-- Project 1 -->
                <div class="col-lg-4 col-md-6" data-scroll="card" data-category="web">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <div class="project-number">01</div>
                            <div class="project-icon">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title">Digital Library</h3>
                            <p class="project-description">Interactive online library system for children featuring animated books, reading progress tracking, and gamified learning experience.</p>
                            <div class="project-tech">
                                <span class="tech-bubble">HTML</span>
                                <span class="tech-bubble">CSS</span>
                                <span class="tech-bubble">JavaScript</span>
                                <span class="tech-bubble">LocalStorage</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <div class="project-links">
                                <button class="btn btn-sm btn-outline-light disabled">
                                    <i class="fas fa-eye me-1"></i>
                                    <span>View Demo</span>
                                </button>
                                <button class="btn btn-sm btn-outline-light disabled ms-2">
                                    <i class="fab fa-github me-1"></i>
                                    <span>Code</span>
                                </button>
                            </div>
                        </div>
                        <div class="project-glow"></div>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="col-lg-4 col-md-6" data-scroll="card" data-delay="0.1" data-category="web">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <div class="project-number">02</div>
                            <div class="project-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title">Student Info Tracker</h3>
                            <p class="project-description">Comprehensive student management system with payment tracking, attendance monitoring, and performance analytics dashboard.</p>
                            <div class="project-tech">
                                <span class="tech-bubble">PHP</span>
                                <span class="tech-bubble">MySQL</span>
                                <span class="tech-bubble">Bootstrap</span>
                                <span class="tech-bubble">XAMPP</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <div class="project-links">
                                <button class="btn btn-sm btn-outline-light disabled">
                                    <i class="fas fa-eye me-1"></i>
                                    <span>View Demo</span>
                                </button>
                                <button class="btn btn-sm btn-outline-light disabled ms-2">
                                    <i class="fab fa-github me-1"></i>
                                    <span>Code</span>
                                </button>
                            </div>
                        </div>
                        <div class="project-glow"></div>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="col-lg-4 col-md-6" data-scroll="card" data-delay="0.2" data-category="tool">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <div class="project-number">03</div>
                            <div class="project-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title">Cypher Converter</h3>
                            <p class="project-description">Advanced cryptographic tool supporting multiple ciphers with conversion history, analysis tools, and real-time encoding/decoding.</p>
                            <div class="project-tech">
                                <span class="tech-bubble">PHP</span>
                                <span class="tech-bubble">MySQL</span>
                                <span class="tech-bubble">JavaScript</span>
                                <span class="tech-bubble">AJAX</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <div class="project-links">
                                <button class="btn btn-sm btn-outline-light disabled">
                                    <i class="fas fa-eye me-1"></i>
                                    <span>View Demo</span>
                                </button>
                                <button class="btn btn-sm btn-outline-light disabled ms-2">
                                    <i class="fab fa-github me-1"></i>
                                    <span>Code</span>
                                </button>
                            </div>
                        </div>
                        <div class="project-glow"></div>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="col-lg-4 col-md-6" data-scroll="card" data-delay="0.3" data-category="tool">
                    <div class="project-card h-100">
                        <div class="project-header">
                            <div class="project-number">04</div>
                            <div class="project-icon">
                                <i class="fas fa-paint-brush"></i>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3 class="project-title">Pixel Design Tool</h3>
                            <p class="project-description">Interactive pixel art editor with custom brushes, color palettes, layer management, and export functionality for digital artists.</p>
                            <div class="project-tech">
                                <span class="tech-bubble">HTML</span>
                                <span class="tech-bubble">CSS</span>
                                <span class="tech-bubble">JavaScript</span>
                                <span class="tech-bubble">Canvas API</span>
                            </div>
                        </div>
                        <div class="project-footer">
                            <div class="project-links">
                                <button class="btn btn-sm btn-outline-light disabled">
                                    <i class="fas fa-eye me-1"></i>
                                    <span>View Demo</span>
                                </button>
                                <button class="btn btn-sm btn-outline-light disabled ms-2">
                                    <i class="fab fa-github me-1"></i>
                                    <span>Code</span>
                                </button>
                            </div>
                        </div>
                        <div class="project-glow"></div>
                    </div>
                </div>
        <!-- Project Background Elements -->
        <div class="projects-bg">
            <div class="bg-element" data-scroll="parallax" data-speed="0.5"></div>
            <div class="bg-element" data-scroll="parallax" data-speed="0.3"></div>
            <div class="bg-element" data-scroll="parallax" data-speed="0.7"></div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title mb-3" data-scroll="text-split">
                    <span class="title-text">Skills & Technologies</span>
                </h2>
                <div class="section-subtitle" data-scroll="opacity">Tools and technologies I work with</div>
            </div>
            
            <div class="row align-items-center">
                <div class="col-lg-6" data-scroll="slide-left">
                    <div class="skills-visual">
                        <div class="orbital-system">
                            <div class="orbital-center">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="orbit orbit-1">
                                <div class="orbital-item">
                                    <i class="fab fa-html5"></i>
                                    <span>HTML</span>
                                </div>
                                <div class="orbital-item">
                                    <i class="fab fa-css3-alt"></i>
                                    <span>CSS</span>
                                </div>
                            </div>
                            <div class="orbit orbit-2">
                                <div class="orbital-item">
                                    <i class="fab fa-js"></i>
                                    <span>JavaScript</span>
                                </div>
                                <div class="orbital-item">
                                    <i class="fab fa-php"></i>
                                    <span>PHP</span>
                                </div>
                            </div>
                            <div class="orbit orbit-3">
                                <div class="orbital-item">
                                    <i class="fas fa-database"></i>
                                    <span>MySQL</span>
                                </div>
                                <div class="orbital-item">
                                    <i class="fas fa-server"></i>
                                    <span>XAMPP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-scroll="slide-right">
                    <div class="skills-content">
                        <div class="skills-category mb-4">
                            <h3><i class="fas fa-globe me-2"></i> Web Development</h3>
                            <div class="skills-list">
                                <div class="skill-item mb-3" data-scroll="progress" data-width="95">
                                    <div class="skill-info d-flex justify-content-between mb-1">
                                        <span>HTML/CSS</span>
                                        <span class="skill-percent">95%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="skill-item mb-3" data-scroll="progress" data-delay="0.1" data-width="85">
                                    <div class="skill-info d-flex justify-content-between mb-1">
                                        <span>JavaScript</span>
                                        <span class="skill-percent">85%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="skill-item mb-3" data-scroll="progress" data-delay="0.2" data-width="80">
                                    <div class="skill-info d-flex justify-content-between mb-1">
                                        <span>PHP</span>
                                        <span class="skill-percent">80%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="skills-category mb-4">
                            <h3><i class="fas fa-database me-2"></i> Database</h3>
                            <div class="skills-list">
                                <div class="skill-item mb-3" data-scroll="progress" data-delay="0.3" data-width="85">
                                    <div class="skill-info d-flex justify-content-between mb-1">
                                        <span>MySQL</span>
                                        <span class="skill-percent">85%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="skill-item mb-3" data-scroll="progress" data-delay="0.4" data-width="90">
                                    <div class="skill-info d-flex justify-content-between mb-1">
                                        <span>XAMPP</span>
                                        <span class="skill-percent">90%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="skills-category">
                            <h3><i class="fas fa-gamepad me-2"></i> Currently Learning</h3>
                            <div class="learning-grid row g-3">
                                <div class="col-3" data-scroll="icon-pop">
                                    <div class="learning-item">
                                        <div class="learning-icon mb-2">
                                            <i class="fab fa-unity"></i>
                                        </div>
                                        <span>Unity</span>
                                    </div>
                                </div>
                                <div class="col-3" data-scroll="icon-pop" data-delay="0.1">
                                    <div class="learning-item">
                                        <div class="learning-icon mb-2">
                                            <i class="fas fa-c"></i>
                                        </div>
                                        <span>C#</span>
                                    </div>
                                </div>
                                <div class="col-3" data-scroll="icon-pop" data-delay="0.2">
                                    <div class="learning-item">
                                        <div class="learning-icon mb-2">
                                            <i class="fab fa-python"></i>
                                        </div>
                                        <span>Python</span>
                                    </div>
                                </div>
                                <div class="col-3" data-scroll="icon-pop" data-delay="0.3">
                                    <div class="learning-item">
                                        <div class="learning-icon mb-2">
                                            <i class="fab fa-java"></i>
                                        </div>
                                        <span>Java</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Animated Code Background -->
        <div class="code-background">
            <div class="code-line" data-scroll="code-line"></div>
            <div class="code-line" data-scroll="code-line" data-delay="0.2"></div>
            <div class="code-line" data-scroll="code-line" data-delay="0.4"></div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title mb-3" data-scroll="text-split">
                    <span class="title-text">Let's Connect</span>
                </h2>
                <div class="section-subtitle" data-scroll="opacity">Ready to create something amazing?</div>
            </div>
            
            <div class="row">
                <div class="col-lg-4" data-scroll="slide-up">
                    <div class="contact-info">
                        <div class="contact-card mb-4">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h3>Email</h3>
                            <p>retsCodes@gmail.com</p>
                        </div>
                        <div class="contact-card mb-4">
                            <div class="contact-icon">
                                <i class="fab fa-github"></i>
                            </div>
                            <h3>GitHub</h3>
                            <p>github.com/retsCodes</p>
                        </div>
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Education</h3>
                            <p>IT 3rd Year Student</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8" data-scroll="slide-up" data-delay="0.1">
                    <div class="contact-form-container">
                        <form class="contact-form" id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Your Name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <input type="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Subject" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="Your Message" rows="5" required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <span>Send Message</span>
                                <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Particles -->
        <div class="contact-particles">
            <div class="particle" data-scroll="float"></div>
            <div class="particle" data-scroll="float" data-delay="0.1"></div>
            <div class="particle" data-scroll="float" data-delay="0.2"></div>
            <div class="particle" data-scroll="float" data-delay="0.3"></div>
            <div class="particle" data-scroll="float" data-delay="0.4"></div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <h2 class="footer-logo">rets<span class="logo-highlight">Codes</span></h2>
                        <p class="footer-tagline">Creating digital experiences with passion</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-links d-flex justify-content-center">
                        <a href="#home" class="footer-link mx-3">Home</a>
                        <a href="#about" class="footer-link mx-3">About</a>
                        <a href="#projects" class="footer-link mx-3">Projects</a>
                        <a href="#skills" class="footer-link mx-3">Skills</a>
                        <a href="#contact" class="footer-link mx-3">Contact</a>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="footer-social d-flex justify-content-lg-end justify-content-center">
                        <a href="https://github.com/retsCodes" class="social-icon mx-2">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-icon mx-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon mx-2">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://discord.com/users/455276155621081098" class="social-icon mx-2">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom text-center pt-4 border-top">
                <p>Made with <i class="fas fa-heart text-danger"></i> and <i class="fas fa-code"></i></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Cursor Follower -->
    <div class="cursor-follower"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="script.js"></script>
    
    <script>
        // Remove preloader when page loads
        window.addEventListener('load', () => {
            const preloader = document.querySelector('.preloader');
            preloader.style.opacity = '0';
            preloader.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        });
        
        // Bootstrap navbar toggle
        document.addEventListener('DOMContentLoaded', function() {
            var navToggler = document.querySelector('.navbar-toggler');
            var navbarNav = document.getElementById('navbarNav');
            
            navToggler.addEventListener('click', function() {
                navbarNav.classList.toggle('show');
            });
        });
    </script>
</body>
</html>