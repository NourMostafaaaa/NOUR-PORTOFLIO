<?php
declare(strict_types=1);
session_start();
if (is_file(__DIR__ . '/config.php')) { require_once __DIR__ . '/config.php'; }

$projects = [
 ['category'=>'ERP','tag'=>'ERP · BUSINESS AUTOMATION','name'=>'Zoho POS — T3M BYOUT','description'=>'Configured a point-of-sale setup for an Egyptian café, covering its catalogue, stock, taxes, payment methods and cashier workflows.','stack'=>'Zoho POS · Retail Operations'],
 ['category'=>'AI','tag'=>'AI · FULL-STACK','name'=>'Roadna — AI Travel Companion','description'=>'Graduation project combining personalized travel recommendations, travel-buddy matching, real-time communication and identity-aware access.','stack'=>'React · Node.js · MongoDB · Socket.IO · Python'],
 ['category'=>'WEB','tag'=>'SMART SYSTEMS · IOT','name'=>'Home Assistant Digital Twin','description'=>'A smart-home and digital-twin exploration connecting Home Assistant, a virtualized environment and a local FastAPI service.','stack'=>'Home Assistant · VMware · FastAPI'],
 ['category'=>'AI','tag'=>'HEALTH TECH · AI','name'=>'MumGuard','description'=>'A thermography-based healthcare application initiative focused on translating a product concept into a usable digital solution.','stack'=>'AI · Product workflows'],
 ['category'=>'ERP','tag'=>'BUSINESS ANALYSIS · ERP','name'=>'Dana Egypt / Alpha Hub','description'=>'Business analysis and solution concepts for supply-chain, logistics, seller onboarding, warehouse operations and connected financial workflows.','stack'=>'Zoho CRM · Books · Inventory · Creator'],
 ['category'=>'ERP','tag'=>'EVENT TECHNOLOGY','name'=>'PUA Intra-Africa 2063','description'=>'Configured and supported a Zoho Backstage event platform, including its event website, registration, ticketing, agendas and attendee operations.','stack'=>'Zoho Backstage · Event operations'],
 ['category'=>'WEB','tag'=>'WEB · BOOKING AUTOMATION','name'=>'The Cursed Hotel','description'=>'Built a themed booking website and configured reservation flows, service availability and Zoho Bookings.','stack'=>'Zoho Sites · Zoho Bookings · CSS'],
 ['category'=>'ERP','tag'=>'ERP · GCC','name'=>'Campo Marzio GCC','description'=>'Supported Zoho One implementation across CRM, Inventory and Creator, including customization, Deluge investigation and data synchronization.','stack'=>'Zoho One · Deluge · CRM · Inventory'],
 ['category'=>'ERP','tag'=>'BUSINESS TRANSFORMATION','name'=>'SahlGCC','description'=>'Discovery and business analysis for a customized CRM/ERP transformation supporting business setup and customer lifecycle processes.','stack'=>'Zoho CRM · Business analysis'],
 ['category'=>'AI','tag'=>'MACHINE LEARNING · CV','name'=>'Clothing Pattern Recognition','description'=>'Developed an image-classification workflow using feature extraction, dimensionality reduction and classical supervised learning, with a simple GUI.','stack'=>'Python · Machine Learning · Computer Vision'],
 ['category'=>'AI','tag'=>'NLP · IMAGE PROCESSING','name'=>'Image Captioning & Translation','description'=>'Created an image-feature pipeline with ORB, edge detection, colour analysis and histograms, plus logic-based caption generation and Arabic translation.','stack'=>'Python · NLP · ORB · Tkinter'],
 ['category'=>'WEB','tag'=>'SOLUTION ARCHITECTURE · EVENTS','name'=>'Pharos University Innovation & Entrepreneurship Center','description'=>'Analyzed requirements and contributed to solution architecture, system workflows and technology planning.','stack'=>'Business analysis · Solution architecture']
];
try {
  if (function_exists('portfolio_db')) $pdo = portfolio_db();
  $stmt = $pdo->query("SELECT category, tag, name, description, stack FROM projects WHERE is_published = 1 ORDER BY sort_order ASC, id DESC");
  $dbProjects = $stmt->fetchAll();
  if ($dbProjects) $projects = $dbProjects;
} catch (Throwable $e) { $pdo = null; }

$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));
  $website = trim((string)($_POST['website'] ?? '')); // honeypot
  if ($website !== '') { $sent = true; }
  elseif (!$pdo) { $error = 'The contact form is temporarily unavailable. Please email me directly.'; }
  elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) { $error = 'Please enter your name, a valid email and a message of at least 10 characters.'; }
  else {
    $stmt = $pdo->prepare('INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$name, $email, $message]);
    $sent = true;
  }
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Nour Moustafa — Oracle Database Specialist and ERP Systems professional. Databases, enterprise systems, software, AI and data.">
<meta name="theme-color" content="#10091b">
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="apple-touch-icon" href="assets/favicon.svg">
<meta property="og:title" content="Nour Moustafa — Portfolio"><meta property="og:description" content="Turning complex ideas into working systems.">
<title>Nour Moustafa | Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<canvas id="network-bg" aria-hidden="true"></canvas>
<header class="topbar"><a class="brand" href="#home"><span class="brand-mark">NM</span> NOUR MOUSTAFA</a><nav><a href="#about">About</a><a href="#experience">Experience</a><a href="#projects">Projects</a><a href="#skills">Skills</a><a href="#contact" class="nav-cta">Let's talk ↗</a></nav></header>
<main>
<section class="hero section" id="home">
 <div class="portrait-wrap"><div class="portrait-glow"></div><div class="portrait-frame"><img src="https://raw.githubusercontent.com/NourMostafaaaa/NOUR-PORTOFLIO/main/wwwroot/images/nour-moustafa-profile.jpg" alt="Portrait of Nour Moustafa" onerror="this.style.display='none';this.parentElement.classList.add('no-photo')"></div><div class="portrait-caption"><span class="caption-mark">NM</span> DATABASES · ERP · DIGITAL SYSTEMS</div><div class="hero-index">A LITTLE ABOUT WHAT I DO</div></div>
 <div class="hero-copy"><div class="signature">Nour Moustafa<span>.</span></div><div class="eyebrow"><i></i> ORACLE DATABASE SPECIALIST &amp; ERP SYSTEMS</div><h1>I turn complex<br>ideas into <span class="circled-word">working systems</span><b>.</b></h1><p class="lead">I connect databases, business processes, software and data to create practical digital solutions.</p><div class="hero-actions"><a class="button primary" href="#projects">Explore my work ↗</a><a class="button ghost" href="#contact">Let's connect</a></div><div class="hero-meta"><span><b>01</b> Oracle &amp; ERP</span><span><b>02</b> AI &amp; Data</span><span><b>03</b> Software</span></div><div class="availability-pill"><i></i> Building smarter systems through technology</div></div>
 <div class="scroll-note">SCROLL TO EXPLORE ↓</div>
</section>
<div class="ticker"><span>ORACLE DATABASES ✳ ERP SYSTEMS ✳ AI &amp; MACHINE LEARNING ✳ DATA ANALYTICS ✳ BUSINESS AUTOMATION ✳</span></div>
<section class="section" id="about"><div class="section-kicker">01 — A LITTLE ABOUT ME</div><div class="about-grid"><h2>Curious by nature.<br><em>Technical by design.</em></h2><div><p class="large-copy">I enjoy connecting technology with the way people, data and businesses actually work.</p><p>My experience spans Oracle database and ERP systems, Zoho implementation and support, business-process analysis, data quality, software projects and AI experimentation. I focus on understanding the problem first, then shaping a practical solution — from requirements and workflows to configuration, testing and documentation.</p><div class="tags"><span>Database systems</span><span>ERP &amp; CRM</span><span>Data &amp; AI</span><span>Solution analysis</span><span>Figma &amp; UI design</span></div></div></div></section>
<section class="section" id="experience"><div class="section-kicker">02 — EXPERIENCE &amp; EDUCATION</div><h2>Where I've been<br><em>and what I've learned.</em></h2><div class="timeline">
<article><time>NOV 2026 — PRESENT</time><div><h3>Egyptian Petrochemicals Company (EPC) <i class="current"></i></h3><p class="role">Oracle Database Specialist &amp; ERP Systems</p><p>Working in the Oracle database and ERP systems domain.</p></div></article>
<article><time>FEB 2026 — 14 NOV 2026</time><div><h3>Pinerium</h3><p class="role">Zoho Jump Start Specialist &amp; Zoho Support Specialist</p><p>Supported CRM/ERP implementations, application configuration, Deluge and Creator solutions, integrations, technical troubleshooting, customer support and documentation.</p></div></article>
<article><time>MAY 2024 — MAY 2025</time><div><h3>Easy Tech</h3><p class="role">Data Analytics &amp; Quality Assurance Assistant · Part-time</p><p>Prepared and validated datasets, performed quality checks, maintained data accuracy and supported operational reporting.</p></div></article>
<article><time>2026 — PRESENT</time><div><h3>Alexandria University</h3><p class="role">Master's in Computer Engineering · In progress</p><p>Faculty of Science, Alexandria University.</p></div></article>
<article><time>2022 — 2026</time><div><h3>Egyptian E-Learning University</h3><p class="role">BSc Computer Science &amp; Information Technology</p><p>Alexandria · Final CGPA: 3.3</p></div></article>
</div></section>
<section class="section projects" id="projects"><div class="section-kicker">03 — SELECTED PROJECTS</div><div class="projects-head"><h2>Ideas turned into<br><em>working solutions.</em></h2><p>Academic, independent and professional work. Client engagements are described at a high level to respect confidentiality.</p></div><div class="filters"><button class="filter active" data-filter="all">All work</button><button class="filter" data-filter="ERP">ERP &amp; Business</button><button class="filter" data-filter="AI">AI &amp; Data</button><button class="filter" data-filter="WEB">Web &amp; Systems</button></div><div class="project-grid">
<?php foreach ($projects as $p): ?><article class="project-card" data-category="<?= e((string)$p['category']) ?>"><div class="project-top"><span><?= e((string)$p['tag']) ?></span><span>↗</span></div><h3><?= e((string)$p['name']) ?></h3><p><?= e((string)$p['description']) ?></p><div class="project-tech"><?= e((string)$p['stack']) ?></div></article><?php endforeach; ?>
</div></section>
<section class="section" id="skills"><div class="section-kicker">04 — SKILLS &amp; TOOLKIT</div><h2>Tools, ideas &amp; skills<br><em>behind the work.</em></h2><div class="skill-grid">
<div><small>01</small><h3>Databases &amp; ERP</h3><p>Oracle database domain, SQL, Zoho One, CRM, Books, Desk, Creator, Inventory, Odoo, ERP workflows and business-process automation.</p></div>
<div><small>02</small><h3>AI &amp; Data</h3><p>Python, machine learning, LLMs, Generative AI, MCP, data cleaning, Power BI, Tableau, Excel and KPI reporting.</p></div>
<div><small>03</small><h3>Development</h3><p>C#, .NET / ASP.NET Core, Python, SQL, JavaScript, HTML, CSS, React, Node.js and REST APIs.</p></div>
<div><small>04</small><h3>IT &amp; Infrastructure</h3><p>Networking, TCP/IP, LAN/WAN, Linux, VoIP, Yeastar PBX, TP-Link Omada, system administration and troubleshooting.</p></div>
<div><small>05</small><h3>UI Design &amp; Prototyping</h3><p>Figma for interface design, wireframes, visual layouts and interactive prototypes.</p></div>
</div></section>
<section class="section credentials" id="credentials"><div class="section-kicker">05 — CERTIFICATIONS &amp; COMMUNITY</div><div class="credential-grid"><div><h2>Always<br><em>learning.</em></h2><p>Selected training, certifications and community involvement.</p></div><div class="credential-list">
<p><b>Zoho</b> — Deluge Mastery 2025, Zoho Creator Business User, Zoho Desk, Zoho One, Zoho Mail Migration Master Class, Zoho AI Accelerator Series 2026.</p>
<p><b>Data &amp; AI</b> — NTI Advanced Data Analyst Scholar, DEPI Data Analysis, NVIDIA / ITI Generative AI, Pathline Data Science, Big Data Engineer Training.</p>
<p><b>Networking &amp; IT</b> — Yeastar Certified Specialist Training, Cisco CCNA Levels 1–3, Cybersecurity (BUE), Alexandria Petroleum Company IT Internship.</p>
<p><b>Community</b> — Bibliotheca Alexandrina, TEDx Alexandria University, Techne Summit, Hult Prize, Rotaract Lighthouse and Enactus.</p>
</div></div></section>
<section class="section contact" id="contact"><div class="section-kicker">06 — CONTACT</div><h2>Have a challenge<br><em>worth solving?</em></h2><p>Let's talk about databases, ERP systems, software, AI, data or your next idea.</p><div class="contact-links"><a href="mailto:nourmoustafa88888@gmail.com">nourmoustafa88888@gmail.com ↗</a><a href="tel:+201277176024">+20 127 717 6024 ↗</a><a href="https://eg.linkedin.com/in/nour-moustafa-11a526264" target="_blank" rel="noopener">LinkedIn ↗</a><a href="https://github.com/NourMostafaaaa" target="_blank" rel="noopener">GitHub ↗</a></div>
<div class="form-wrap"><h3>Send a message</h3><?php if ($sent): ?><p class="success">Thank you — your message has been received.</p><?php elseif ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?><form method="post" action="#contact"><input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true"><label>Your name<input name="name" maxlength="100" required></label><label>Email address<input type="email" name="email" maxlength="190" required></label><label>Your message<textarea name="message" rows="4" minlength="10" maxlength="5000" required></textarea></label><button class="button primary" type="submit" name="contact_submit">Send message ↗</button></form></div>
<div class="availability"><i></i> Alexandria, Egypt · English &amp; Arabic</div></section>
</main><footer><span>© <?= date('Y') ?> Nour Moustafa</span><span>Designed with purpose · Built for the web</span></footer>
<script src="assets/app.js"></script>
</body></html>