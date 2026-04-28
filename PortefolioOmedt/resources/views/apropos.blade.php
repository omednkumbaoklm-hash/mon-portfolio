<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>À propos | NKUMBA OMED</title>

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

/* About Section */
.about-container {
max-width: 1100px;
margin: 0 auto;
padding: 40px 20px 100px;
}

.about-card {
background: rgba(13, 13, 21, 0.8);
border: 1px solid rgba(153, 102, 204, 0.3);
border-radius: 10px;
padding: 50px;
margin-bottom: 40px;
transition: all 0.4s ease;
}

.about-card:hover {
border-color: var(--ruby);
box-shadow: 0 0 30px rgba(224, 17, 95, 0.2);
}

.about-layout {
display: grid;
grid-template-columns: 350px 1fr;
gap: 50px;
align-items: start;
}

.about-photo {
position: relative;
}

.photo-frame {
width: 100%;
height: 350px;
background: linear-gradient(135deg, var(--deep-purple), var(--amethyst));
border-radius: 10px;
display: flex;
align-items: center;
justify-content: center;
position: relative;
overflow: hidden;
box-shadow: 0 10px 40px rgba(107, 45, 91, 0.4);
}

.photo-frame::before {
content: '';
position: absolute;
inset: 0;
border: 3px solid var(--amethyst);
border-radius: 10px;
}

.photo-frame img {
width: 100%;
height: 100%;
object-fit: cover;
border-radius: 10px;
}

.photo-placeholder {
text-align: center;
color: var(--text-muted);
margin-top: 15px;
font-size: 0.9rem;
}

.about-content h2 {
font-family: 'Orbitron', sans-serif;
font-size: 2rem;
color: var(--amethyst);
margin-bottom: 20px;
}

.about-content h3 {
font-family: 'Orbitron', sans-serif;
font-size: 1.3rem;
color: var(--emerald);
margin-bottom: 15px;
margin-top: 30px;
}

.about-content p {
color: var(--text-muted);
line-height: 1.9;
margin-bottom: 20px;
font-size: 1.1rem;
}

.about-content strong {
color: var(--amethyst);
}

/* Info Grid */
.info-grid {
display: grid;
grid-template-columns: repeat(2, 1fr);
gap: 20px;
margin-top: 30px;
}

.info-item {
display: flex;
align-items: center;
gap: 15px;
padding: 15px;
background: rgba(107, 45, 91, 0.1);
border-radius: 8px;
border: 1px solid rgba(153, 102, 204, 0.2);
}

.info-item i {
font-size: 1.5rem;
color: var(--amethyst);
width: 40px;
text-align: center;
}

.info-item span {
color: var(--text-light);
font-size: 1rem;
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
@media (max-width: 900px) {
.about-layout {
grid-template-columns: 1fr;
}

.about-photo {
max-width: 300px;
margin: 0 auto;
}

.photo-frame {
height: 300px;
}

.info-grid {
grid-template-columns: 1fr;
}
}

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

.about-card {
padding: 25px;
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
<a href="/" >Accueil</a>
<a href="/apropos" class="active">À propos</a>
<a href="/competence">Compétences</a>
<a href="/project">Projets</a>
<a href="/contact">Contact</a>
</nav>

<header class="page-header">
<h1>À propos de moi</h1>
<p>Découvrez mon parcours et mes aspirations</p>
</header>

<section class="about-container">
<div class="about-card">
<div class="about-layout">
<div class="about-photo">
<div class="photo-frame">
  <img src="{{ asset('images/profilnk.png') }}" alt="Photo de NKUMBA OMED">
</div>
<p class="photo-placeholder"></p>
</div>

<div class="about-content">
<h2>OMED NKUMBA</h2>
<p>
Bonjour ! Je suis <strong>OMED NKUMBA</strong>, développeur frontend passionné par la création d'expériences web modernes, élégantes et performantes.
</p>

<h3>Mon parcours</h3>
<p>
Je suis passionné par le développement web depuis 2 années environs. J'ai acquis une expertise dans la création d'interfaces utilisateur réactives et interactives. Ma passion pour la technologie et mon sens de la créativité me permettent de transformer vos idées en réalité numérique.
</p>

<h3>Ce que je fais</h3>
<p>
Je développe des sites web modernes en utilisant les dernières technologies comme HTML5, CSS3, JavaScript, React et bien d'autres. Je m'efforce toujours de créer des interfaces utilisateur qui sont à la fois belles et fonctionnelles.
</p>

<div class="info-grid">
<div class="info-item">
<i class="fas fa-map-marker-alt"></i>
<span>Disponible en télétravail</span>
</div>
<div class="info-item">
<i class="fas fa-language"></i>
<span>Français, Anglais</span>
</div>
<div class="info-item">
<i class="fas fa-envelope"></i>
<span><a href="mailto:omednkumbaoklm@gmail.com">omednkumbaoklm@gmail.com</a></span>
</div>
<div class="info-item">
<i class="fas fa-briefcase"></i>
<span>Freelance Disponible</span>
</div>
</div>

<div style="margin-top: 30px;">
<a href="projects.html" class="btn">
<i class="fas fa-briefcase"></i>
Voir mes projets
</a>
<a href="contact.html" class="btn">
<i class="fas fa-paper-plane"></i>
Me contacter
</a>
</div>
</div>
</div>
</div>
</section>

<footer>
<p>© 2026 <a href="index.html">NKUMBA OMED</a> // Développeur Frontend</p>
</footer>

</body>
</html>