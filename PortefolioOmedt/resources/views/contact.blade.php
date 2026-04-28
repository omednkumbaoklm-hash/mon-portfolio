
<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | OMED NKUMBA</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

:root{
--deep-purple:#6B2D5B;
--amethyst:#9966CC;
--ruby:#E0115F;
--sapphire:#0F52BA;
--dark-bg:#0a0a0f;
--text-light:#e0e0e0;
--text-muted:#888;
}

*{margin:0;padding:0;box-sizing:border-box}

body{
font-family:'Rajdhani',sans-serif;
background:var(--dark-bg);
color:var(--text-light);
overflow-x:hidden;
}

/* Background */

.luxury-bg{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
z-index:-1;
overflow:hidden;
}

.luxury-bg::before{
content:'';
position:absolute;
width:100%;
height:100%;
background:
radial-gradient(circle at 20% 20%, rgba(107,45,91,0.3),transparent 50%),
radial-gradient(circle at 80% 80%, rgba(15,82,186,0.25),transparent 50%),
var(--dark-bg);
animation:pulse 8s infinite;
}

@keyframes pulse{
0%,100%{opacity:1}
50%{opacity:.8}
}

/* Orbs */

.orb{
position:absolute;
border-radius:50%;
filter:blur(80px);
animation:float 20s infinite ease-in-out;
}

.orb-1{width:400px;height:400px;background:rgba(107,45,91,0.25);top:10%;left:5%}
.orb-2{width:350px;height:350px;background:rgba(224,17,95,0.2);top:50%;right:10%}
.orb-3{width:300px;height:300px;background:rgba(15,82,186,0.2);bottom:20%;left:25%}

@keyframes float{
0%,100%{transform:translate(0,0)}
50%{transform:translate(30px,-30px)}
}

/* NAV */

nav{
display:flex;
justify-content:center;
gap:35px;
padding:25px;
background:rgba(10,10,15,.9);
position:sticky;
top:0;
z-index:100;
backdrop-filter:blur(15px);
}

nav a{
color:var(--text-light);
text-decoration:none;
font-weight:600;
font-family:'Orbitron';
letter-spacing:2px;
text-transform:uppercase;
}

nav a:hover{
color:var(--amethyst);
text-shadow:0 0 10px var(--amethyst);
}

/* HEADER */

.page-header{
text-align:center;
padding:80px 20px 40px;
}

.page-header h1{
font-family:'Orbitron';
font-size:3rem;
background:linear-gradient(135deg,var(--deep-purple),var(--amethyst),var(--ruby));
-webkit-background-clip:text;
color:transparent;
margin-bottom:15px;
}

.page-header p{
color:var(--text-muted);
font-size:1.2rem;
}

/* CONTACT */

.contact-container{
max-width:1100px;
margin:auto;
padding:40px 20px 100px;
}

.contact-wrapper{
display:grid;
grid-template-columns:1fr 1.5fr;
gap:50px;
}

/* INFO */

.contact-info-card{
background:rgba(13,13,21,.8);
border:1px solid rgba(153,102,204,.3);
border-radius:15px;
padding:40px;
}

.contact-item{
display:flex;
gap:20px;
margin-bottom:20px;
}

.contact-item i{
font-size:1.5rem;
color:var(--amethyst);
}

/* SOCIAL */

.social-links{
display:flex;
gap:15px;
margin-top:20px;
}

.social-link{
width:50px;
height:50px;
display:flex;
align-items:center;
justify-content:center;
border:2px solid var(--amethyst);
border-radius:10px;
color:var(--amethyst);
text-decoration:none;
}

.social-link:hover{
background:var(--amethyst);
color:#000;
}

/* FORM */

.contact-form-card{
background:rgba(13,13,21,.8);
border:1px solid rgba(153,102,204,.3);
border-radius:15px;
padding:40px;
}

.form-group{
position:relative;
margin-bottom:25px;
}

.form-group input,
.form-group textarea{
width:100%;
padding:18px;
background:#111;
border:1px solid #444;
border-radius:8px;
color:white;
font-size:1rem;
}

.form-group textarea{
min-height:150px;
}

.form-group label{
position:absolute;
left:20px;
top:18px;
color:#888;
pointer-events:none;
transition:.3s;
}

.form-group input:focus~label,
.form-group input:valid~label,
.form-group textarea:focus~label,
.form-group textarea:valid~label{
top:-10px;
font-size:.75rem;
color:var(--ruby);
background:var(--dark-bg);
padding:0 5px;
}

.btn{
width:100%;
padding:18px;
border:2px solid var(--amethyst);
background:transparent;
color:var(--amethyst);
font-family:'Orbitron';
font-weight:700;
cursor:pointer;
}

.btn:hover{
background:var(--amethyst);
color:black;
}

/* FOOTER */

footer{
text-align:center;
padding:40px;
background:#0a0a0f;
color:#888;
}

@media(max-width:900px){
.contact-wrapper{
grid-template-columns:1fr;
}
}

</style>
</head>

<body>

<div class="luxury-bg">
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
</div>

<nav><a href="{{ url('/') }}">Accueil</a>
<a href="{{ url('/apropos') }}">À propos</a>
<a href="{{ url('/competence') }}">Compétences</a>
<a href="{{ url('/projects') }}">Projets</a>
<a href="{{ url('/contact') }}">Contact</a>
</nav>

<header class="page-header">
<h1>Me Contacter</h1>
<p>N'hésitez pas à me joindre pour discuter de vos projets</p>
</header>

<section class="contact-container">

<div class="contact-wrapper">

<div class="contact-info-card">

<h3><i class="fas fa-paper-plane"></i> Restons en contact</h3>

<div class="contact-item">
<i class="fas fa-envelope"></i>
<div>
<h4>Email</h4>
<p>omednkumbaoklm@gmail.com</p>
</div>
</div>

<div class="contact-item">
<i class="fas fa-map-marker-alt"></i>
<div>
<h4>Localisation</h4>
<p>Lubumbashi • Télétravail</p>
</div>
</div>

<div class="social-links">

<a href="https://github.com/" class="social-link"><i class="fab fa-github"></i></a>
<a href="https://linkedin.com/" class="social-link"><i class="fab fa-linkedin"></i></a>
<a href="https://instagram.com/call_me_mr_nkumba" class="social-link"><i class="fab fa-instagram"></i></a>
<a href="https://wa.me/243990834913" class="social-link"><i class="fab fa-whatsapp"></i></a>

</div>

</div>

<div class="contact-form-card">

<h3><i class="fas fa-edit"></i> Envoyer un message</h3>

<form action="{{ route('contact.send') }}" method="POST">
    @csrf

<div class="form-group">
<input type="text" name="name" required>
<label>Votre nom</label>
</div>

<div class="form-group">
<input type="email" name="email" required>
<label>Votre email</label>
</div>

<div class="form-group">
<input type="text" name="subject" required>
<label>Sujet</label>
</div>

<div class="form-group">
<textarea name="message" required></textarea>
<label>Votre message</label>
</div>

<button type="submit" class="btn">
<i class="fas fa-paper-plane"></i> Envoyer le message
</button>

</form>
@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif
</div>

</div>

</section>

<footer>
<p>© 2026 NKUMBA OMED — Développeur Frontend</p>
</footer>

</body>
</html>
```
