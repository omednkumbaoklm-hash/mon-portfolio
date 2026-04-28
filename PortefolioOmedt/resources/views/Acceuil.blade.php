<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NKUMBA OMED | Développeur Frontend</title>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

:root {
--deep-purple: rgb(235, 203, 21);
--amethyst: #1e9b1e;
--ruby: #E0115F;
--ruby-dark: #9B111E;
--sapphire: #ddd017;
--emerald: #50C878;
--emerald-dark: #2E8B57;
--dark-bg: #0a0a0f;
--dark-bg-2: #0d0d15;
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
radial-gradient(ellipse at 20% 20%, rgb(245, 200, 3) 0%, transparent 50%),
radial-gradient(ellipse at 80% 80%, rgba(31, 156, 27, 0.25) 0%, transparent 50%),
radial-gradient(ellipse at 50% 50%, rgba(250, 124, 6, 0.829) 0%, transparent 70%),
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

.orb-4 {
width: 250px;
height: 250px;
background: rgba(153, 102, 204, 0.18);
bottom: 30%;
right: 30%;
animation-delay: -7s;
}

@keyframes orb-float {
0%, 100% { transform: translate(0, 0) scale(1); }
25% { transform: translate(30px, -30px) scale(1.05); }
50% { transform: translate(-20px, 20px) scale(0.95); }
75% { transform: translate(20px, 30px) scale(1.02); }
}

/* Particles */
.particles {
position: absolute;
width: 100%;
height: 100%;
}

.particle {
position: absolute;
width: 3px;
height: 3px;
background: var(--amethyst);
border-radius: 50%;
animation: particle-float 15s infinite;
opacity: 0.6;
}

@keyframes particle-float {
0%, 100% { transform: translateY(0) translateX(0); opacity: 0.6; }
50% { transform: translateY(-100px) translateX(50px); opacity: 0.2; }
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

nav a:hover{
color: var(--amethyst);
text-shadow: 0 0 10px var(--amethyst), 0 0 20px var(--deep-purple);
}

nav a:hover::before {
transform: scaleX(1);
}

/* Header */
header{
text-align:center;
padding:150px 20px;
position: relative;
min-height: 100vh;
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
}

h1{
font-family: 'Orbitron', sans-serif;
font-size: 4.5rem;
font-weight: 900;
margin-bottom: 20px;
background: linear-gradient(135deg, var(--deep-purple), var(--amethyst), var(--ruby), var(--sapphire));
background-size: 300% 100%;
-webkit-background-clip: text;
color: transparent;
background-clip: text;
animation: gradient-flow 6s linear infinite, fadeInUp 1s ease-out;
letter-spacing: 5px;
}

@keyframes gradient-flow {
0% { background-position: 0% 50%; }
100% { background-position: 300% 50%; }
}

@keyframes fadeInUp {
from { opacity: 0; transform: translateY(40px); }
to { opacity: 1; transform: translateY(0); }
}

.subtitle {
font-family: 'Orbitron', sans-serif;
font-size: 1.4rem;
color: var(--emerald);
margin-bottom: 15px;
opacity: 0;
animation: fadeInUp 1s ease-out 0.3s forwards, luxury-pulse 2s ease-in-out infinite;
text-transform: uppercase;
letter-spacing: 3px;
}

header p {
font-size: 1.2rem;
color: var(--text-muted);
max-width: 650px;
line-height: 1.8;
margin: 25px auto;
opacity: 0;
animation: fadeInUp 1s ease-out 0.6s forwards;
}

/* Sections */
.section{
width:90%;
max-width:1200px;
margin:auto;
padding:100px 0;
}

.section-title {
font-family: 'Orbitron', sans-serif;
font-size: 2.8rem;
text-align: center;
margin-bottom: 60px;
position: relative;
color: var(--text-light);
text-transform: uppercase;
letter-spacing: 4px;
}

.section-title::before {
content: '< ';
color: var(--amethyst);
}

.section-title::after {
content: ' />';
color: var(--amethyst);
}

.section-title::after {
content: '';
position: absolute;
bottom: -20px;
left: 50%;
transform: translateX(-50%);
width: 200px;
height: 2px;
background: linear-gradient(90deg, transparent, var(--deep-purple), var(--amethyst), var(--ruby), transparent);
}

/* Cards */
.card{
background: rgba(13, 13, 21, 0.8);
border: 1px solid rgba(153, 102, 204, 0.3);
padding: 45px;
border-radius: 5px;
margin: 25px 0;
transition: all 0.4s ease;
position: relative;
overflow: hidden;
}

.card::before {
content: '';
position: absolute;
top: 0;
left: -100%;
width: 100%;
height: 100%;
background: linear-gradient(90deg, transparent, rgba(153, 102, 204, 0.1), transparent);
transition: left 0.5s ease;
}

.card:hover{
transform: translateY(-10px);
border-color: var(--ruby);
box-shadow: 
0 0 20px rgba(224, 17, 95, 0.3),
inset 0 0 20px rgba(224, 17, 95, 0.05);
}

.card:hover::before {
left: 100%;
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

/* Vibration animation */
.btn.vibrate {
animation: vibrate 0.3s ease-in-out;
}

@keyframes vibrate {
0%, 100% { transform: translateX(0) rotate(0deg); }
20% { transform: translateX(-5px) rotate(-2deg); }
40% { transform: translateX(5px) rotate(2deg); }
60% { transform: translateX(-5px) rotate(-2deg); }
80% { transform: translateX(5px) rotate(2deg); }
}

/* Skills Grid */
.skills{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:25px;
}

.skill{
background: rgba(13, 13, 21, 0.8);
padding: 30px;
border-radius: 5px;
text-align:center;
border: 1px solid rgba(153, 102, 204, 0.2);
transition: all 0.3s ease;
position: relative;
}

.skill::before {
content: '';
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 3px;
background: linear-gradient(90deg, var(--deep-purple), var(--ruby));
transform: scaleX(0);
transition: transform 0.3s ease;
}

.skill:hover {
transform: translateY(-8px);
border-color: var(--amethyst);
box-shadow: 0 0 30px rgba(153, 102, 204, 0.3);
}

.skill:hover::before {
transform: scaleX(1);
}

.skill-icon {
font-size: 2.5rem;
margin-bottom: 15px;
color: var(--amethyst);
transition: all 0.3s ease;
}

.skill:hover .skill-icon {
color: var(--ruby);
text-shadow: 0 0 15px var(--ruby);
}

.skill-name {
font-family: 'Orbitron', sans-serif;
font-size: 1rem;
color: var(--text-light);
letter-spacing: 1px;
}

/* Projects */
.projets{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:35px;
}

.projet{
background: rgba(13, 13, 21, 0.8);
padding: 35px;
border-radius: 5px;
border: 1px solid rgba(153, 102, 204, 0.2);
transition: all 0.4s ease;
position: relative;
}

.projet:hover {
transform: translateY(-15px) rotateX(5deg);
border-color: var(--sapphire);
box-shadow: 
0 15px 40px rgba(15, 82, 186, 0.3),
0 0 30px rgba(15, 82, 186, 0.1);
}

.projet-icon {
font-size: 3rem;
color: var(--deep-purple);
margin-bottom: 20px;
transition: all 0.3s ease;
}

.projet:hover .projet-icon {
color: var(--sapphire);
text-shadow: 0 0 20px var(--sapphire);
}

.projet h3 {
font-family: 'Orbitron', sans-serif;
color: var(--amethyst);
margin-bottom: 20px;
font-size: 1.3rem;
text-transform: uppercase;
letter-spacing: 2px;
}

.projet p {
color: var(--text-muted);
line-height: 1.8;
margin-bottom: 25px;
}

.projet-tags {
display: flex;
flex-wrap: wrap;
gap: 10px;
margin-bottom: 20px;
}

.projet-tag {
padding: 6px 15px;
background: rgba(107, 45, 91, 0.2);
border: 1px solid var(--deep-purple);
border-radius: 2px;
font-size: 0.75rem;
color: var(--amethyst);
font-family: 'Orbitron', sans-serif;
text-transform: uppercase;
letter-spacing: 1px;
}

/* Contact */
.contact input,
.contact textarea{
width:100%;
padding: 18px;
margin: 20px 0;
border:none;
border-radius: 3px;
background: rgba(13, 13, 21, 0.8);
color: var(--text-light);
font-family: 'Rajdhani', sans-serif;
font-size: 1.1rem;
border: 1px solid rgba(153, 102, 204, 0.3);
transition: all 0.3s ease;
}

.contact input:focus,
.contact textarea:focus{
outline: none;
border-color: var(--ruby);
box-shadow: 
0 0 15px rgba(224, 17, 95, 0.3),
inset 0 0 10px rgba(224, 17, 95, 0.05);
}

.contact input::placeholder,
.contact textarea::placeholder{
color: var(--text-muted);
font-family: 'Orbitron', sans-serif;
font-size: 0.9rem;
}

/* Contact Info Icons */
.contact-item {
display: flex;
align-items: center;
gap: 15px;
margin-bottom: 20px;
color: var(--text-light);
}

.contact-item i {
width: 40px;
height: 40px;
background: rgba(107, 45, 91, 0.2);
border: 1px solid var(--deep-purple);
border-radius: 50%;
display: flex;
align-items: center;
justify-content: center;
color: var(--amethyst);
transition: all 0.3s ease;
}

.contact-item:hover i {
background: var(--deep-purple);
color: var(--text-light);
}

/* Social Links */
.social-links {
display: flex;
justify-content: center;
gap: 25px;
margin-top: 35px;
}

.social-link {
width: 60px;
height: 60px;
background: rgba(13, 13, 21, 0.8);
border: 2px solid var(--amethyst);
border-radius: 5px;
display: flex;
align-items: center;
justify-content: center;
color: var(--amethyst);
text-decoration: none;
font-family: 'Orbitron', sans-serif;
font-weight: 700;
font-size: 1.5rem;
transition: all 0.3s ease;
}

.social-link:hover {
background: var(--amethyst);
color: var(--dark-bg);
transform: translateY(-8px) rotate(5deg);
box-shadow: 
0 10px 30px rgba(153, 102, 204, 0.4),
0 0 50px rgba(153, 102, 204, 0.2);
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

/* Scroll Animations */
.fade-in {
opacity: 0;
transform: translateY(50px);
transition: all 0.8s ease;
}

.fade-in.visible {
opacity: 1;
transform: translateY(0);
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

h1 {
font-size: 2.2rem;
letter-spacing: 2px;
}

.subtitle {
font-size: 1rem;
}

header p {
font-size: 1rem;
padding: 0 15px;
}

.section {
padding: 60px 15px;
}

.section-title {
font-size: 1.8rem;
}

.card {
padding: 25px;
}

.projets {
grid-template-columns: 1fr;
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

::-webkit-scrollbar-thumb:hover {
background: linear-gradient(180deg, var(--ruby), var(--sapphire));
}

</style>
</head>

<body>

<!-- Luxurious Animated Background -->
<div class="luxury-bg">
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="orb orb-4"></div>
<div class="particles" id="particles"></div>
</div>

<nav>

<a href="{{ url('/') }}">Accueil</a>
<a href="{{ url('/apropos') }}">À propos</a>
<a href="{{ url('/competence') }}">Compétences</a>
<a href="/projects">Projets</a>
<a href="{{ url('/contact') }}">Contact</a>
</nav>

<header id="accueil">

<h1>OMED NKUMBA</h1>
<p class="subtitle">Développeur Frontend</p>

<p>
Création d'interfaces web modernes, dynamiques et performantes.
Transformez vos idées en expériences numériques élégantes.
</p>

<a href="about.html" class="btn" onclick="effet(this)">
<i class="fas fa-user"></i>
En savoir plus
</a>

<a href="projects.html" class="btn" onclick="effet(this)">
<i class="fas fa-briefcase"></i>
Voir mes projets
</a>

</header>

<section id="competences" class="section">

<h2 class="section-title fade-in">Compétences</h2>

<div class="skills">

<div class="skill fade-in">
<i class="fab fa-html5 skill-icon"></i>
<div class="skill-name">HTML5 & CSS3</div>
</div>

<div class="skill fade-in">
<i class="fab fa-js-square skill-icon"></i>
<div class="skill-name">JavaScript</div>
</div>

<div class="skill fade-in">
<i class="fas fa-mobile-alt skill-icon"></i>
<div class="skill-name">Responsive Design</div>
</div>

<div class="skill fade-in">
<i class="fab fa-react skill-icon"></i>
<div class="skill-name">React</div>
</div>

<div class="skill fade-in">
<i class="fas fa-magic skill-icon"></i>
<div class="skill-name">Animations Web</div>
</div>

<div class="skill fade-in">
<i class="fab fa-git-alt skill-icon"></i>
<div class="skill-name">Git & GitHub</div>
</div>

<div class="skill fade-in">
<i class="fas fa-palette skill-icon"></i>
<div class="skill-name">UI / UX Design</div>
</div>

<div class="skill fade-in">
<i class="fas fa-tachometer-alt skill-icon"></i>
<div class="skill-name">Optimisation</div>
</div>

</div>

<div style="text-align: center; margin-top: 40px;">
<a href="skills.html" class="btn" onclick="effet(this)">
<i class="fas fa-code"></i>
Toutes mes compétences
</a>
</div>

</section>

<section id="projets" class="section">

<h2 class="section-title fade-in">Projets</h2>

<div class="projets">

<div class="projet fade-in">
<i class="fas fa-book-open projet-icon"></i>
<h3>Bibliothèque Numérique</h3>
<p>
Plateforme web permettant de consulter des livres
et auteurs avec interface moderne et intuitive.
</p>
<div class="projet-tags">
<span class="projet-tag">HTML</span>
<span class="projet-tag">CSS</span>
<span class="projet-tag">JavaScript</span>
</div>
<button class="btn" onclick="effet(this)">Voir</button>
</div>

<div class="projet fade-in">
<i class="fas fa-briefcase projet-icon"></i>
<h3>Gestion d'Entreprise</h3>
<p>
Application web pour la gestion des clients,
contrats et projets avec tableau de bord.
</p>
<div class="projet-tags">
<span class="projet-tag">React</span>
<span class="projet-tag">Node.js</span>
<span class="projet-tag">MongoDB</span>
</div>
<button class="btn" onclick="effet(this)">Voir</button>
</div>

<div class="projet fade-in">
<i class="fas fa-microchip projet-icon"></i>
<h3>Projet Arduino</h3>
<p>
Système intelligent de feu de signalisation
basé sur Arduino Mega et capteurs ultrasons.
</p>
<div class="projet-tags">
<span class="projet-tag">Arduino</span>
<span class="projet-tag">C++</span>
<span class="projet-tag">IoT</span>
</div>
<button class="btn" onclick="effet(this)">Voir</button>
</div>

</div>

<div style="text-align: center; margin-top: 40px;">
<a href="projects.html" class="btn" onclick="effet(this)">
<i class="fas fa-folder-open"></i>
Tous les projets
</a>
</div>

</section>

<section id="contact" class="section">

<h2 class="section-title fade-in">Contact</h2>

<div class="card contact fade-in">

<div class="contact-item">
<i class="fas fa-envelope"></i>
<span>contact@nkumbaomed.dev</span>
</div>

<div class="contact-item">
<i class="fas fa-map-marker-alt"></i>
<span>Disponible en télétravail</span>
</div>

<div class="social-links">
<a href="https://github.com/" target="_blank" class="social-link">
<i class="fab fa-github"></i>
</a>
<a href="https://linkedin.com/" target="_blank" class="social-link">
<i class="fab fa-linkedin-in"></i>
</a>
<a href="https://twitter.com/" target="_blank" class="social-link">
<i class="fab fa-twitter"></i>
</a>
</div>

<div style="text-align: center; margin-top: 30px;">
<a href="/contact" class="btn" onclick="effet(this)">
<i class="fas fa-paper-plane"></i>
Me contacter
</a>
</div>

</div>

</section>

<footer>

<p>© 2026 <a href="index.html">NKUMBA OMED</a> // Développeur Frontend</p>

</footer>

<audio id="son">
<source src="https://assets.mixkit.co/sfx/preview/mixkit-modern-technology-select-3124.mp3">
</audio>

<script>

// Particle generation
const particlesContainer = document.getElementById('particles');

for (let i = 0; i < 30; i++) {
const particle = document.createElement('div');
particle.className = 'particle';
particle.style.left = Math.random() * 100 + '%';
particle.style.top = Math.random() * 100 + '%';
particle.style.animationDelay = Math.random() * 15 + 's';
particle.style.animationDuration = (10 + Math.random() * 10) + 's';

if (Math.random() > 0.5) {
particle.style.background = 'var(--ruby)';
}

particlesContainer.appendChild(particle);
}

// Sound and vibration effect
function effet(btn) {
let son = document.getElementById("son");

son.currentTime = 0;
son.play().catch(() => {});

if(navigator.vibrate){
navigator.vibrate(120);
}

// Add vibration animation
if (btn) {
btn.classList.add('vibrate');
setTimeout(() => {
btn.classList.remove('vibrate');
}, 300);
}
}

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

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
anchor.addEventListener('click', function(e) {
e.preventDefault();
const target = document.querySelector(this.getAttribute('href'));
if (target) {
target.scrollIntoView({
behavior: 'smooth',
block: 'start'
});
}
});
});

</script>

</body>
</html>
