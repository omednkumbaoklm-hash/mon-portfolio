<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Compétences | NKUMBA OMED</title>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

:root {
--deep-purple: #6B2D5B;
--amethyst: #9966CC;
--ruby: #E0115F;
--ruby-dark: #9B111E;
--sapphire: #0F52BA;
--emerald: #50C878;
--emerald-dark: #2E8B57;
--dark-bg: #0a0a0f;
--text-light: #e0e0e0;
--text-muted: #888;
}

* {
margin: 0;
padding: 0;
box-sizing: border-box;
}

body{
margin:0;
font-family:'Rajdhani', sans-serif;
background: var(--dark-bg);
color: var(--text-light);
scroll-behavior: smooth;
overflow-x: hidden;
}

/* Luxurious Animated Background */
.luxury-bg {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
z-index: -1;
overflow: hidden;
}

.luxury-bg::before {
content: '';
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 100%;
background: 
radial-gradient(ellipse at 20% 20%, rgba(107, 45, 91, 0.3) 0%, transparent 50%),
radial-gradient(ellipse at 80% 80%, rgba(15, 82, 186, 0.25) 0%, transparent 50%),
radial-gradient(ellipse at 50% 50%, rgba(153, 102, 204, 0.15) 0%, transparent 70%),
var(--dark-bg);
animation: luxury-pulse 8s ease-in-out infinite;
}

@keyframes luxury-pulse {
0%, 100% { opacity: 1; }
50% { opacity: 0.8; }
}

/* Floating Luxury Orbs */
.orb {
position: absolute;
border-radius: 50%;
filter: blur(80px);
animation: orb-float 20s infinite ease-in-out;
}

.orb-1 {
width: 400px;
height: 400px;
background: rgba(107, 45, 91, 0.25);
top: 10%;
left: 5%;
animation-delay: 0s;
}

.orb-2 {
width: 350px;
height: 350px;
background: rgba(224, 17, 95, 0.2);
top: 50%;
right: 10%;
animation-delay: -5s;
}

.orb-3 {
width: 300px;
height: 300px;
background: rgba(15, 82, 186, 0.2);
bottom: 20%;
left: 25%;
animation-delay: -10s;
}

@keyframes orb-float {
0%, 100% { transform: translate(0, 0) scale(1); }
25% { transform: translate(30px, -30px) scale(1.05); }
50% { transform: translate(-20px, 20px) scale(0.95); }
75% { transform: translate(20px, 30px) scale(1.02); }
}

/* Navigation */
nav{
display:flex;
justify-content:center;
gap:35px;
padding:25px;
background:rgba(10, 10, 15, 0.9);
position:sticky;
top:0;
z-index:100;
backdrop-filter: blur(15px);
border-bottom: 1px solid rgba(153, 102, 204, 0.3);
}

nav a{
color: var(--text-light);
text-decoration:none;
font-weight: 600;
font-size: 1rem;
letter-spacing: 2px;
text-transform: uppercase;
position: relative;
transition: all 0.3s ease;
font-family: 'Orbitron', sans-serif;
}

nav a::before {
content: '';
position: absolute;
bottom: -8px;
left: 0;
width: 100%;
height: 2px;
background: linear-gradient(90deg, var(--deep-purple), var(--amethyst), var(--ruby));
transform: scaleX(0);
transform-origin: left;
transition: transform 0.3s ease;
}

nav a:hover, nav a.active {
color: var(--amethyst);
text-shadow: 0 0 10px var(--amethyst), 0 0 20px var(--deep-purple);
}

nav a:hover::before, nav a.active::before {
transform: scaleX(1);
}

/* Page Header */
.page-header {
text-align: center;
padding: 80px 20px 40px;
}

.page-header h1 {
font-family: 'Orbitron', sans-serif;
font-size: 3rem;
background: linear-gradient(135deg, var(--deep-purple), var(--amethyst), var(--ruby));
-webkit-background-clip: text;
color: transparent;
background-clip: text;
margin-bottom: 15px;
}

.page-header p {
color: var(--text-muted);
font-size: 1.2rem;
}

/* Skills Section */
.skills-container {
max-width: 1100px;
margin: 0 auto;
padding: 40px 20px 100px;
}

.skills-category {
margin-bottom: 50px;
}

.skills-category h2 {
font-family: 'Orbitron', sans-serif;
font-size: 1.8rem;
color: var(--amethyst);
margin-bottom: 30px;
display: flex;
align-items: center;
gap: 15px;
}

.skills-category h2 i {
font-size: 1.5rem;
}

.skills-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
gap: 25px;
}

.skill-card {
background: rgba(13, 13, 21, 0.8);
border: 1px solid rgba(153, 102, 204, 0.3);
border-radius: 10px;
padding: 30px;
transition: all 0.4s ease;
position: relative;
overflow: hidden;
}

.skill-card::before {
content: '';
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 3px;
background: linear-gradient(90deg, var(--deep-purple), var(--amethyst));
transform: scaleX(0);
transform-origin: left;
transition: transform 0.3s ease;
}

.skill-card:hover {
transform: translateY(-10px);
border-color: var(--ruby);
box-shadow: 0 15px 40px rgba(224, 17, 95, 0.2);
}

.skill-card:hover::before {
transform: scaleX(1);
}

.skill-header {
display: flex;
align-items: center;
gap: 20px;
margin-bottom: 20px;
}

.skill-icon {
font-size: 2.5rem;
color: var(--amethyst);
transition: all 0.3s ease;
}

.skill-card:hover .skill-icon {
color: var(--ruby);
text-shadow: 0 0 20px var(--ruby);
}

.skill-title {
font-family: 'Orbitron', sans-serif;
font-size: 1.2rem;
color: var(--text-light);
}

.skill-description {
color: var(--text-muted);
line-height: 1.7;
margin-bottom: 20px;
font-size: 0.95rem;
}

.skill-bar {
height: 8px;
background: rgba(153, 102, 204, 0.2);
border-radius: 4px;
overflow: hidden;
position: relative;
}

.skill-progress {
height: 100%;
background: linear-gradient(90deg, var(--deep-purple), var(--amethyst));
border-radius: 4px;
width: 0;
transition: width 1.5s ease;
}

.skill-card.visible .skill-progress {
width: var(--progress);
}

.skill-percent {
position: absolute;
right: 0;
top: -25px;
font-family: 'Orbitron', sans-serif;
font-size: 0.9rem;
color: var(--amethyst);
}

/* Tools Section */
.tools-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
gap: 20px;
}

.tool-item {
background: rgba(13, 13, 21, 0.8);
border: 1px solid rgba(153, 102, 204, 0.2);
border-radius: 10px;
padding: 25px;
text-align: center;
transition: all 0.3s ease;
}

.tool-item:hover {
transform: translateY(-5px);
border-color: var(--sapphire);
box-shadow: 0 10px 30px rgba(15, 82, 186, 0.2);
}

.tool-item i {
font-size: 2.5rem;
color: var(--amethyst);
margin-bottom: 15px;
transition: all 0.3s ease;
}

.tool-item:hover i {
color: var(--sapphire);
text-shadow: 0 0 15px var(--sapphire);
}

.tool-item span {
font-family: 'Orbitron', sans-serif;
font-size: 0.9rem;
color: var(--text-light);
}

/* Buttons */
.btn{
display:inline-flex;
align-items: center;
gap: 10px;
padding: 16px 35px;
margin: 15px;
border: 2px solid var(--amethyst);
border-radius: 3px;
font-weight: 700;
font-family: 'Orbitron', sans-serif;
cursor:pointer;
background: transparent;
color: var(--amethyst);
transition: all 0.3s ease;
text-transform: uppercase;
letter-spacing: 2px;
position: relative;
overflow: hidden;
text-decoration: none;
}

.btn::before {
content: '';
position: absolute;
top: 0;
left: -100%;
width: 100%;
height: 100%;
background: linear-gradient(90deg, transparent, rgba(153, 102, 204, 0.3), transparent);
transition: left 0.5s ease;
}

.btn:hover{
background: var(--amethyst);
color: var(--dark-bg);
box-shadow: 
0 0 20px var(--amethyst),
0 0 40px var(--deep-purple);
}

.btn:hover::before {
left: 100%;
}

/* Footer */
footer{
text-align:center;
padding: 45px;
color: var(--text-muted);
background: rgba(10, 10, 15, 0.9);
border-top: 1px solid rgba(153, 102, 204, 0.2);
font-family: 'Orbitron', sans-serif;
font-size: 0.9rem;
position: fixed;
bottom: 0;
width: 100%;
}

footer a {
color: var(--amethyst);
text-decoration: none;
transition: all 0.3s ease;
}

footer a:hover {
color: var(--ruby);
text-shadow: 0 0 10px var(--ruby);
}

/* Responsive */
@media (max-width: 768px) {
nav {
gap: 15px;
padding: 15px;
flex-wrap: wrap;
}

nav a {
font-size: 0.8rem;
}

.page-header h1 {
font-size: 2rem;
}

.skills-grid {
grid-template-columns: 1fr;
}

.tools-grid {
grid-template-columns: repeat(2, 1fr);
}
}

/* Scrollbar */
::-webkit-scrollbar {
width: 8px;
}

::-webkit-scrollbar-track {
background: var(--dark-bg);
}

::-webkit-scrollbar-thumb {
background: linear-gradient(180deg, var(--deep-purple), var(--amethyst));
border-radius: 4px;
}

/* Animations */
.fade-in {
opacity: 0;
transform: translateY(30px);
transition: all 0.8s ease;
}

.fade-in.visible {
opacity: 1;
transform: translateY(0);
}

</style>
</head>

<body>

<!-- Luxurious Animated Background -->
<div class="luxury-bg">
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
</div>

<nav>
<a href="{{ url('/') }}">Accueil</a>
<a href="{{ url('/apropos') }}">À propos</a>
<a href="{{ url('/competence') }}">Compétences</a>
<a href="{{ url('/projects') }}">Projets</a>
<a href="{{ url('/contact') }}">Contact</a>

</nav>

<header class="page-header">

<h1>Mes Compétences</h1>
<p>Les technologies et outils que je maîtrise</p>

</header>

<section class="skills-container">

<!-- Frontend Skills -->
<div class="skills-category">
<h2><i class="fas fa-code"></i> Frontend</h2>
<div class="skills-grid">
<div class="skill-card fade-in">
<div class="skill-header">
<i class="fab fa-html5 skill-icon"></i>
<div class="skill-title">HTML5 & CSS3</div>
</div>
<div class="skill-description">Création de structures sémantiques et de styles modernes avec CSS Grid, Flexbox et animations</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 95%"></div>
</div>
</div>

<div class="skill-card fade-in">
<div class="skill-header">
<i class="fab fa-js-square skill-icon"></i>
<div class="skill-title">JavaScript</div>
</div>
<div class="skill-description">Développement d'interfaces interactives avec ES6+, DOM manipulation et AJAX</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 90%"></div>
</div>
</div>

<div class="skill-card fade-in">
<div class="skill-header">
<i class="fab fa-react skill-icon"></i>
<div class="skill-title">React</div>
</div>
<div class="skill-description">Création d'applications web modernes avec React, Hooks et Context API</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 85%"></div>
</div>
</div>

<div class="skill-card fade-in">
<div class="skill-header">
<i class="fas fa-mobile-alt skill-icon"></i>
<div class="skill-title">Responsive Design</div>
</div>
<div class="skill-description">Design adaptatif pour tous les appareils avec Mobile-First approach</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 92%"></div>
</div>
</div>
</div>
</div>

<!-- Backend Skills -->
<div class="skills-category">
<h2><i class="fas fa-server"></i> Backend</h2>
<div class="skills-grid">
<div class="skill-card fade-in">
<div class="skill-header">
<i class="fab fa-node-js skill-icon"></i>
<div class="skill-title">Node.js</div>
</div>
<div class="skill-description">Développement de serveur et API REST avec Express.js</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 75%"></div>
</div>
</div>

<div class="skill-card fade-in">
<div class="skill-header">
<i class="fas fa-database skill-icon"></i>
<div class="skill-title">MongoDB</div>
</div>
<div class="skill-description">Base de données NoSQL pour applications web modernes</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 70%"></div>
</div>
</div>

<div class="skill-card fade-in">
<div class="skill-header">
<i class="fab fa-python skill-icon"></i>
<div class="skill-title">Python</div>
</div>
<div class="skill-description">Programmation Python pour automatisation et scripts</div>
<div class="skill-bar">
<div class="skill-progress" style="--progress: 65%"></div>
</div>
</div>
</div>
</div>

<!-- Tools & Other -->
<div class="skills-category">
<h2><i class="fas fa-tools"></i> Outils</h2>
<div class="tools-grid">
<div class="tool-item fade-in">
<i class="fab fa-git-alt"></i>
<span>Git</span>
</div>
<div class="tool-item fade-in">
<i class="fab fa-github"></i>
<span>GitHub</span>
</div>
<div class="tool-item fade-in">
<i class="fab fa-vscode"></i>
<span>VS Code</span>
</div>
<div class="tool-item fade-in">
<i class="fab fa-figma"></i>
<span>Figma</span>
</div>
<div class="tool-item fade-in">
<i class="fab fa-npm"></i>
<span>NPM</span>
</div>
<div class="tool-item fade-in">
<i class="fab fa-docker"></i>
<span>Docker</span>
</div>
</div>
</div>

<div style="text-align: center; margin-top: 50px;">
<a href="projects.html" class="btn">
<i class="fas fa-briefcase"></i>
Voir mes projets
</a>
<a href="contact.html" class="btn">
<i class="fas fa-paper-plane"></i>
Me contacter
</a>
</div>

</section>

<footer>

<p>© 2026 <a href="index.html">NKUMBA OMED</a> // Développeur Frontend</p>

</footer>

<script>
// Scroll animations
const observerOptions = {
threshold: 0.1,
rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) {
entry.target.classList.add('visible');
}
});
}, observerOptions);

document.querySelectorAll('.fade-in').forEach(el => {
observer.observe(el);
});
</script>

</body>
</html>
