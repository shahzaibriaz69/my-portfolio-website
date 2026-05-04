<?php
require_once 'config.php';
$db = getDB();

// Fetch all data
$services = $db->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
$projects = $db->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();

$name     = getSetting('hero_name');
$title    = getSetting('hero_title');
$bio      = getSetting('hero_bio');
$about    = getSetting('about_text');
$email    = getSetting('email');
$phone    = getSetting('phone');
$location = getSetting('location');
$twitter  = getSetting('twitter');
$linkedin = getSetting('linkedin');
$github   = getSetting('github');
$instagram= getSetting('instagram');
$accent   = getSetting('primary_color') ?: '#c9a96e';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($name) ?> — Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root {
    --accent: <?= htmlspecialchars($accent) ?>;
    --bg: #0a0a0a;
    --bg2: #111111;
    --bg3: #1a1a1a;
    --text: #f0ece4;
    --muted: #888;
    --border: rgba(255,255,255,0.08);
    --card: #141414;
    --shadow: 0 20px 60px rgba(0,0,0,0.5);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.7;
    overflow-x: hidden;
}

/* ── NOISE OVERLAY ── */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 9999;
    opacity: 0.4;
}

/* ── NAV ── */
nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    padding: 1.2rem 4rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(10,10,10,0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
    transition: all .3s;
}

.nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--accent);
    text-decoration: none;
    letter-spacing: 0.02em;
}

.nav-links {
    display: flex;
    gap: 2.5rem;
    list-style: none;
}

.nav-links a {
    color: var(--muted);
    text-decoration: none;
    font-size: 0.85rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    transition: color .25s;
    font-weight: 500;
}

.nav-links a:hover { color: var(--accent); }

.nav-admin {
    background: transparent;
    border: 1px solid var(--accent);
    color: var(--accent);
    padding: 0.45rem 1.2rem;
    border-radius: 3px;
    font-size: 0.8rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    text-decoration: none;
    transition: all .25s;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
}

.nav-admin:hover {
    background: var(--accent);
    color: var(--bg);
}

/* ── HERO ── */
#hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 0 4rem;
    position: relative;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 70% 50%, rgba(201,169,110,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 40% 40% at 20% 80%, rgba(201,169,110,0.04) 0%, transparent 50%);
}

.hero-grid-lines {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
    background-size: 60px 60px;
}

.hero-content {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
    padding-top: 5rem;
}

.hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    opacity: 0;
    animation: fadeUp .8s .2s forwards;
}

.hero-eyebrow::before {
    content: '';
    width: 40px;
    height: 1px;
    background: var(--accent);
}

.hero-eyebrow span {
    font-size: 0.8rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--accent);
    font-weight: 500;
}

.hero-name {
    font-family: 'Playfair Display', serif;
    font-size: clamp(3.5rem, 8vw, 7rem);
    font-weight: 900;
    line-height: 1.0;
    letter-spacing: -0.02em;
    opacity: 0;
    animation: fadeUp .8s .35s forwards;
}

.hero-name em {
    font-style: italic;
    color: var(--accent);
}

.hero-subtitle {
    font-size: 1.1rem;
    color: var(--muted);
    margin-top: 1.5rem;
    max-width: 480px;
    font-weight: 300;
    opacity: 0;
    animation: fadeUp .8s .5s forwards;
}

.hero-cta {
    display: flex;
    gap: 1.2rem;
    margin-top: 2.5rem;
    opacity: 0;
    animation: fadeUp .8s .65s forwards;
}

.btn-primary {
    background: var(--accent);
    color: var(--bg);
    padding: 0.85rem 2.2rem;
    border-radius: 3px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: 0.05em;
    transition: all .25s;
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(201,169,110,0.3);
}

.btn-outline {
    border: 1px solid var(--border);
    color: var(--text);
    padding: 0.85rem 2.2rem;
    border-radius: 3px;
    text-decoration: none;
    font-size: 0.9rem;
    letter-spacing: 0.05em;
    transition: all .25s;
}

.btn-outline:hover {
    border-color: var(--accent);
    color: var(--accent);
}

.hero-scroll {
    position: absolute;
    bottom: 3rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    opacity: 0;
    animation: fadeIn 1s 1.2s forwards;
}

.hero-scroll span {
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--muted);
}

.scroll-line {
    width: 1px;
    height: 50px;
    background: linear-gradient(var(--accent), transparent);
    animation: scrollPulse 2s infinite;
}

/* ── SECTIONS ── */
section {
    padding: 7rem 4rem;
}

.section-header {
    text-align: center;
    margin-bottom: 5rem;
}

.section-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--accent);
    font-weight: 600;
    margin-bottom: 1rem;
}

.section-tag::before, .section-tag::after {
    content: '';
    width: 20px;
    height: 1px;
    background: var(--accent);
}

.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3.2rem);
    font-weight: 700;
    line-height: 1.15;
}

.section-title em {
    font-style: italic;
    color: var(--accent);
}

/* ── ABOUT ── */
#about {
    background: var(--bg2);
}

.about-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6rem;
    align-items: center;
}

.about-visual {
    position: relative;
}

.about-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 3rem;
    position: relative;
    overflow: hidden;
}

.about-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--accent), transparent);
}

.about-monogram {
    font-family: 'Playfair Display', serif;
    font-size: 6rem;
    font-weight: 900;
    color: var(--accent);
    opacity: 0.15;
    line-height: 1;
    margin-bottom: 1rem;
}

.stat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-top: 2rem;
}

.stat-item {
    text-align: center;
    padding: 1.2rem;
    background: var(--bg3);
    border-radius: 4px;
    border: 1px solid var(--border);
}

.stat-number {
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
    color: var(--accent);
    font-weight: 700;
}

.stat-label {
    font-size: 0.75rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-top: 0.3rem;
}

.about-text h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    font-weight: 700;
}

.about-text p {
    color: #aaa;
    margin-bottom: 1.2rem;
    font-weight: 300;
    font-size: 1rem;
}

.contact-info {
    margin-top: 2rem;
    display: flex;
    flex-direction: column;
    gap: 0.7rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 0.9rem;
    color: var(--muted);
}

.contact-item .ci-icon {
    color: var(--accent);
    font-size: 1rem;
    width: 20px;
}

/* ── SERVICES ── */
#services {
    background: var(--bg);
}

.services-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
}

.service-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
    transition: transform .3s, border-color .3s, box-shadow .3s;
    cursor: default;
}

.service-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(201,169,110,0.05), transparent);
    opacity: 0;
    transition: opacity .3s;
}

.service-card:hover {
    transform: translateY(-6px);
    border-color: rgba(201,169,110,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.service-card:hover::after { opacity: 1; }

.service-icon {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    display: block;
}

.service-num {
    position: absolute;
    top: 2rem; right: 2rem;
    font-family: 'Playfair Display', serif;
    font-size: 4rem;
    font-weight: 900;
    color: var(--accent);
    opacity: 0.06;
    line-height: 1;
}

.service-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.8rem;
}

.service-card p {
    color: var(--muted);
    font-size: 0.9rem;
    line-height: 1.7;
}

.service-price {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
    font-size: 0.85rem;
    color: var(--accent);
    font-weight: 600;
    letter-spacing: 0.05em;
}

.empty-state {
    grid-column: 1/-1;
    text-align: center;
    padding: 4rem;
    color: var(--muted);
    font-size: 0.95rem;
}

/* ── WORK / PORTFOLIO ── */
#work {
    background: var(--bg2);
}

.work-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
}

.project-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
    transition: transform .3s, box-shadow .3s;
}

.project-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow);
}

.project-thumb {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    background: var(--bg3);
}

.project-thumb-placeholder {
    width: 100%;
    height: 220px;
    background: linear-gradient(135deg, var(--bg3), var(--bg2));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: var(--border);
    font-family: 'Playfair Display', serif;
    letter-spacing: -0.05em;
    font-weight: 900;
}

.project-body {
    padding: 1.8rem;
}

.project-cat {
    font-size: 0.7rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--accent);
    font-weight: 600;
    margin-bottom: 0.6rem;
}

.project-body h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 0.6rem;
}

.project-body p {
    color: var(--muted);
    font-size: 0.88rem;
    line-height: 1.65;
}

.project-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    margin-top: 1.2rem;
}

.tag {
    background: var(--bg3);
    border: 1px solid var(--border);
    padding: 0.25rem 0.7rem;
    border-radius: 2px;
    font-size: 0.72rem;
    color: var(--muted);
    letter-spacing: 0.05em;
}

.project-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-top: 1.2rem;
    color: var(--accent);
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    transition: gap .2s;
}

.project-link:hover { gap: 0.7rem; }

/* ── CONTACT ── */
#contact {
    background: var(--bg);
    text-align: center;
}

.contact-inner {
    max-width: 600px;
    margin: 0 auto;
}

.contact-inner p {
    color: var(--muted);
    font-size: 1.05rem;
    margin-bottom: 2.5rem;
    font-weight: 300;
}

.contact-links {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-top: 3rem;
}

.social-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--muted);
    text-decoration: none;
    font-size: 0.85rem;
    letter-spacing: 0.05em;
    transition: color .25s;
    padding: 0.5rem;
}

.social-link:hover { color: var(--accent); }

/* ── FOOTER ── */
footer {
    background: var(--bg2);
    border-top: 1px solid var(--border);
    padding: 2rem 4rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.82rem;
    color: var(--muted);
}

footer a {
    color: var(--accent);
    text-decoration: none;
}

/* ── ANIMATIONS ── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

@keyframes scrollPulse {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.3; }
}

.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity .7s, transform .7s;
}
.reveal.visible {
    opacity: 1;
    transform: none;
}

/* ── MOBILE ── */
@media (max-width: 768px) {
    nav { padding: 1rem 1.5rem; }
    .nav-links { display: none; }
    section { padding: 5rem 1.5rem; }
    #hero { padding: 0 1.5rem; }
    .about-inner { grid-template-columns: 1fr; gap: 3rem; }
    footer { flex-direction: column; gap: 1rem; text-align: center; }
    .work-grid, .services-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
    <a href="#" class="nav-logo"><?= htmlspecialchars($name) ?></a>
    <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
    <a href="admin.php" class="nav-admin">Admin Panel</a>
</nav>

<!-- HERO -->
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid-lines"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">
            <span>Welcome to my portfolio</span>
        </div>
        <h1 class="hero-name">
            <?php
            $parts = explode(' ', htmlspecialchars($name), 2);
            echo $parts[0];
            if (isset($parts[1])) echo ' <em>' . $parts[1] . '</em>';
            ?>
        </h1>
        <p class="hero-subtitle"><?= htmlspecialchars(getSetting('hero_title')) ?> — <?= htmlspecialchars($bio) ?></p>
        <div class="hero-cta">
            <a href="#work" class="btn-primary">View My Work</a>
            <a href="#contact" class="btn-outline">Get In Touch</a>
        </div>
    </div>
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div class="about-inner">
        <div class="about-visual reveal">
            <div class="about-card">
                <div class="about-monogram"><?= strtoupper(substr($name,0,1)) ?></div>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-number"><?= count($projects) ?>+</div>
                        <div class="stat-label">Projects Done</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= count($services) ?>+</div>
                        <div class="stat-label">Services</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="about-text reveal">
            <div class="section-tag">About Me</div>
            <h3>Crafting Excellence, <em>One Project at a Time</em></h3>
            <p><?= nl2br(htmlspecialchars($about)) ?></p>
            <div class="contact-info">
                <?php if($email): ?><div class="contact-item"><span class="ci-icon">✉</span> <?= htmlspecialchars($email) ?></div><?php endif; ?>
                <?php if($phone): ?><div class="contact-item"><span class="ci-icon">☎</span> <?= htmlspecialchars($phone) ?></div><?php endif; ?>
                <?php if($location): ?><div class="contact-item"><span class="ci-icon">◉</span> <?= htmlspecialchars($location) ?></div><?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services">
    <div class="section-header reveal">
        <div class="section-tag">What I Do</div>
        <h2 class="section-title">My <em>Services</em></h2>
    </div>
    <div class="services-grid">
        <?php if (empty($services)): ?>
            <div class="empty-state">
                <p>No services added yet. <a href="admin.php" style="color:var(--accent)">Add your services →</a></p>
            </div>
        <?php else: ?>
            <?php foreach ($services as $i => $s): ?>
            <div class="service-card reveal">
                <span class="service-icon"><?= htmlspecialchars($s['icon']) ?></span>
                <span class="service-num"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
                <h3><?= htmlspecialchars($s['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
                <?php if ($s['price']): ?>
                <div class="service-price">Starting at <?= htmlspecialchars($s['price']) ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- WORK -->
<section id="work">
    <div class="section-header reveal">
        <div class="section-tag">Portfolio</div>
        <h2 class="section-title">Selected <em>Work</em></h2>
    </div>
    <div class="work-grid">
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <p>No projects added yet. <a href="admin.php" style="color:var(--accent)">Add your projects →</a></p>
            </div>
        <?php else: ?>
            <?php foreach ($projects as $p): ?>
            <div class="project-card reveal">
                <?php if ($p['image'] && file_exists(UPLOAD_DIR . $p['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="project-thumb" alt="<?= htmlspecialchars($p['title']) ?>">
                <?php else: ?>
                    <div class="project-thumb-placeholder"><?= strtoupper(substr($p['title'],0,2)) ?></div>
                <?php endif; ?>
                <div class="project-body">
                    <?php if($p['category']): ?>
                    <div class="project-cat"><?= htmlspecialchars($p['category']) ?></div>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($p['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
                    <?php if($p['tags']): ?>
                    <div class="project-tags">
                        <?php foreach(explode(',',$p['tags']) as $tag): ?>
                        <span class="tag"><?= trim(htmlspecialchars($tag)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if($p['link']): ?>
                    <a href="<?= htmlspecialchars($p['link']) ?>" target="_blank" class="project-link">View Project →</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- CONTACT -->
<section id="contact">
    <div class="contact-inner">
        <div class="section-header reveal">
            <div class="section-tag">Get In Touch</div>
            <h2 class="section-title">Let's Work <em>Together</em></h2>
        </div>
        <p class="reveal">Have a project in mind? I'd love to hear about it. Drop me a message and let's create something extraordinary.</p>
        <a href="mailto:<?= htmlspecialchars($email) ?>" class="btn-primary reveal">Send Me an Email</a>
        <div class="contact-links reveal">
            <?php if($twitter && $twitter != '#'): ?><a href="<?= htmlspecialchars($twitter) ?>" class="social-link" target="_blank">🐦 Twitter</a><?php endif; ?>
            <?php if($linkedin && $linkedin != '#'): ?><a href="<?= htmlspecialchars($linkedin) ?>" class="social-link" target="_blank">💼 LinkedIn</a><?php endif; ?>
            <?php if($github && $github != '#'): ?><a href="<?= htmlspecialchars($github) ?>" class="social-link" target="_blank">🐙 GitHub</a><?php endif; ?>
            <?php if($instagram && $instagram != '#'): ?><a href="<?= htmlspecialchars($instagram) ?>" class="social-link" target="_blank">📸 Instagram</a><?php endif; ?>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <span>© <?= date('Y') ?> <?= htmlspecialchars($name) ?>. All rights reserved.</span>
    <a href="admin.php">⚙ Manage Content</a>
</footer>

<script>
// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// Nav shrink on scroll
const nav = document.querySelector('nav');
window.addEventListener('scroll', () => {
    nav.style.padding = window.scrollY > 50 ? '0.8rem 4rem' : '1.2rem 4rem';
});
</script>

</body>
</html>
