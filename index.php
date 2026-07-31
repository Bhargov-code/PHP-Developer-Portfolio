<?php 
require_once 'config/db.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    $projects = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhargov Konwar | Modern Portfolio</title>

    <meta name="description" content="Portfolio of Bhargov Konwar - Computer Science Engineering Student & Backend Developer.">
    <meta property="og:title" content="Bhargov Konwar | Portfolio">
    <meta property="og:description" content="Explore my projects, skills, and experience.">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="portfolio.css">
</head>
<body>

<div class="cursor-dot" data-cursor-dot></div>
<div class="cursor-outline" data-cursor-outline></div>

<div id="loader" class="loader-wrapper">
    <div class="spinner"></div>
</div>

<header class="navbar glass">
    <div class="logo">
        Bhargov<span>.</span>
    </div>

    <nav class="nav-links">
        <a href="#home"><i class="fa-solid fa-house"></i> Home</a>
        <a href="#about"><i class="fa-solid fa-user"></i> About</a>
        <a href="#experience"><i class="fa-solid fa-briefcase"></i> Experience</a>
        <a href="#github"><i class="fa-brands fa-github"></i> GitHub</a>
        <a href="#skills"><i class="fa-solid fa-code"></i> Skills</a>
        <a href="#projects"><i class="fa-solid fa-laptop-code"></i> Projects</a>
        <a href="#contact"><i class="fa-solid fa-envelope"></i> Contact</a>
    </nav>

    <button id="theme-toggle" class="theme-btn" aria-label="Toggle Theme">
        <i class="fa-solid fa-moon"></i>
    </button>
</header>

<section class="hero-section" id="home">
    <div class="hero-content">
        <h1 class="hero-title">
            Hi, I'm <span class="highlight">Bhargov Konwar</span>
        </h1>

        <h2 class="hero-subtitle">
            Computer Science Student & Backend Developer
        </h2>

        <p class="hero-description">
            Passionate Computer Science Engineering student focused on building
            robust backends, intelligent ML applications, and responsive modern web experiences.
        </p>

        <div class="cta-buttons">
            <a href="resume.html" class="btn btn-primary">View Resume</a>
            <a href="#projects" class="btn btn-secondary">My Projects</a>
        </div>

        <div class="social-icons">
            <a href="https://github.com/Bhargov-code" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Email"><i class="fas fa-envelope"></i></a>
        </div>
    </div>

    <div class="hero-image">
        <div class="image-card glass-card">
            <img src="pexels-samimibirfotografci-319596948-16229171.jpg" alt="Bhargov Konwar">
            <div class="image-overlay">
                <h3>Bhargov Konwar</h3>
                <p>🎓 Computer Science Student</p>
                <p>💻 Backend Developer</p>
                <p>📍 Assam, India</p>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="stat-item">
        <h3 class="counter" data-target="10">10</h3>
        <p>Projects Built</p>
    </div>
    <div class="stat-item">
        <h3 class="counter" data-target="5">5</h3>
        <p>Certifications</p>
    </div>
    <div class="stat-item">
        <h3 class="counter" data-target="85">85</h3>
        <p>Git Commits</p>
    </div>
</section>

<section class="about" id="about">
    <h2 class="section-title">About Me</h2>
    <div class="about-container">
        <div class="about-text glass-card" style="padding: 25px; text-align: center;">
            <h3>Hello, I'm Bhargov Konwar</h3>
            <p>
                I am a Computer Science Engineering student focused on building robust backends, intelligent machine learning applications, and responsive modern web applications.
            </p>
        </div>
    </div>
</section>

<section class="github-stats-section" id="github" style="padding: 40px 20px; text-align: center;">
    <h2 class="section-title">GitHub Activity</h2>
    <div class="glass-card" style="padding: 25px; max-width: 900px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
        <img src="https://github-readme-stats.vercel.app/api?username=Bhargov-code&show_icons=true&theme=tokyonight&hide_border=true" alt="Bhargov's GitHub Stats" style="max-width: 100%; height: auto;">
        <img src="https://github-readme-stats.vercel.app/api/top-langs/?username=Bhargov-code&layout=compact&theme=tokyonight&hide_border=true" alt="Top Languages" style="max-width: 100%; height: auto;">
        <img src="https://github-readme-streak-stats.herokuapp.com/?user=Bhargov-code&theme=tokyonight&hide_border=true" alt="GitHub Streak" style="max-width: 100%; height: auto;">
    </div>
</section>

<section class="timeline-section" id="experience" style="padding: 60px 20px;">
    <h2 class="section-title">Experience & Education</h2>
    <div class="timeline-wrapper glass-card" style="padding: 30px; max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">
        <div class="timeline-item" style="border-left: 3px solid var(--primary, #3b82f6); padding-left: 20px; position: relative;">
            <div style="position: absolute; left: -8px; top: 0; width: 13px; height: 13px; background: var(--primary, #3b82f6); border-radius: 50%;"></div>
            <span style="font-size: 0.85rem; color: var(--primary, #3b82f6); font-weight: 600;">Academic Coursework</span>
            <h3 style="margin: 5px 0; font-size: 1.2rem;">B.Tech in Computer Science & Engineering</h3>
            <p style="color: var(--text-muted, #94a3b8); font-size: 0.95rem;">Dibrugarh University Institute of Engineering and Technology (DUIET)</p>
            <p style="color: var(--text-muted, #94a3b8); font-size: 0.9rem; margin-top: 5px;">
                Specializing in Compiler Design, Theory of Computation, Operating Systems, Machine Learning, and Web Technologies.
            </p>
        </div>

        <div class="timeline-item" style="border-left: 3px solid var(--accent, #a855f7); padding-left: 20px; position: relative;">
            <div style="position: absolute; left: -8px; top: 0; width: 13px; height: 13px; background: var(--accent, #a855f7); border-radius: 50%;"></div>
            <span style="font-size: 0.85rem; color: var(--accent, #a855f7); font-weight: 600;">Projects & Practical Work</span>
            <h3 style="margin: 5px 0; font-size: 1.2rem;">Full Stack & Machine Learning Developer</h3>
            <p style="color: var(--text-muted, #94a3b8); font-size: 0.95rem;">Personal & Academic Development</p>
            <p style="color: var(--text-muted, #94a3b8); font-size: 0.9rem; margin-top: 5px;">
                Developed smart image scanners using DeepFace/Kaggle, built sentiment analysis hotel review portals in PHP/MySQL, and engineered shell scripts and compiler tools.
            </p>
        </div>
    </div>
</section>

<section class="skills" id="skills">
    <h2 class="section-title">Skills</h2>
    <div class="skills-wrapper">
        <div class="skill-card glass-card">
            <p>HTML / CSS <span>90%</span></p>
            <div class="progress-bar"><div class="progress-fill" style="width: 90%;"></div></div>
        </div>
        <div class="skill-card glass-card">
            <p>Java / C / Shell Scripting <span>85%</span></p>
            <div class="progress-bar"><div class="progress-fill" style="width: 85%;"></div></div>
        </div>
        <div class="skill-card glass-card">
            <p>Python / Deep Learning / PHP <span>80%</span></p>
            <div class="progress-bar"><div class="progress-fill" style="width: 80%;"></div></div>
        </div>
    </div>
</section>

<section class="projects" id="projects">
    <h2 class="section-title">Projects</h2>

    <div class="project-controls">
        <input type="text" id="projectSearch" placeholder="Search projects by tech..." class="glass-input">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="web">Web Dev</button>
            <button class="filter-btn" data-filter="ai">AI / ML</button>
        </div>
    </div>

    <div class="project-grid">
        <?php if (!empty($projects)): ?>
            <?php foreach ($projects as $project): ?>
                <div class="project-card glass-card" data-category="<?= htmlspecialchars($project['category'] ?? 'web'); ?>">
                    <h3><?= htmlspecialchars($project['title']); ?></h3>
                    <p><?= htmlspecialchars($project['description']); ?></p>
                    <div class="tags">
                        <?php 
                        $tags = explode(',', $project['tags']);
                        foreach ($tags as $tag): 
                        ?>
                            <span class="tag"><?= htmlspecialchars(trim($tag)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="project-card glass-card" data-category="web">
                <h3>Hotel Review System</h3>
                <p>Sentiment Analysis project developed during academic coursework.</p>
                <div class="tags">
                    <span class="tag">Python</span>
                    <span class="tag">PHP</span>
                    <span class="tag">MySQL</span>
                </div>
            </div>
            <div class="project-card glass-card" data-category="ai">
                <h3>Smart Scanner</h3>
                <p>Real-time detection and scanning system using Python and Deep Learning models.</p>
                <div class="tags">
                    <span class="tag">Python</span>
                    <span class="tag">DeepFace</span>
                    <span class="tag">TensorFlow</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="contact" id="contact">
    <h2 class="section-title">Contact Me</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <p style="color: #10b981; text-align: center; margin-bottom: 15px; font-weight: 600;">
            ✓ Message sent successfully! I will get back to you soon.
        </p>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
        <p style="color: #ef4444; text-align: center; margin-bottom: 15px; font-weight: 600;">
            ✕ Failed to send message. Please fill out all fields correctly.
        </p>
    <?php endif; ?>

    <form class="contact-form glass-card" id="contactForm" action="process_contact.php" method="POST">
        <div class="input-container"><input type="text" name="name" placeholder="Your Name" required></div>
        <div class="input-container"><input type="email" name="email" placeholder="Your Email" required></div>
        <div class="input-container"><textarea name="message" rows="5" placeholder="Write your message" required></textarea></div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</section>

<div id="projectModal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center;">
    <div class="modal-content glass-card" style="max-width:600px; width:90%; padding:30px; position:relative; background: rgba(20, 20, 30, 0.95); border: 1px solid rgba(255,255,255,0.1);">
        <span class="close-modal" id="closeModal" style="position:absolute; top:15px; right:20px; font-size:1.5rem; cursor:pointer; color:#fff;">&times;</span>
        <h3 id="modalTitle" style="font-size:1.5rem; margin-bottom:10px;"></h3>
        <p id="modalDescription" style="color:var(--text-muted, #94a3b8); margin-bottom:15px;"></p>
        <div id="modalTags" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;"></div>
        <a id="modalLink" href="https://github.com/Bhargov-code" target="_blank" class="btn btn-primary" style="display:inline-block;">View Project Source</a>
    </div>
</div>

<footer>
    <p>© 2026 Bhargov Konwar | All Rights Reserved</p>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Back to Top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script src="script.js"></script>
</body>
</html>