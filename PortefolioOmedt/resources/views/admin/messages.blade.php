<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Messages reçus</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
--deep-purple: rgb(235, 203, 21);
--amethyst: #1e9b1e;
--ruby: #E0115F;
--sapphire: #ddd017;
--dark-bg: #0a0a0f;
--text-light: #e0e0e0;
--text-muted: #888;
}

* {
margin: 0;
padding: 0;
box-sizing: border-box;
}

body {
font-family: 'Rajdhani', sans-serif;
background: var(--dark-bg);
color: var(--text-light);
overflow-x: hidden;
}

/* NAV */
nav {
display:flex;
justify-content:center;
gap:35px;
padding:25px;
background:rgba(10,10,15,0.9);
position:sticky;
top:0;
z-index:100;
backdrop-filter: blur(15px);
border-bottom: 1px solid rgba(153,102,204,0.3);
}

nav a {
color: var(--text-light);
text-decoration:none;
font-weight:600;
text-transform:uppercase;
font-family:'Orbitron',sans-serif;
transition:0.3s;
}

nav a:hover {
color: var(--amethyst);
}

/* TITLE */
h1 {
text-align:center;
font-family:'Orbitron',sans-serif;
margin:50px 0;
font-size:2.5rem;
color: var(--amethyst);
}

/* MESSAGE CARD */
.container {
max-width: 1000px;
margin: auto;
padding: 20px;
}

.message-card {
background: rgba(13,13,21,0.9);
border:1px solid rgba(153,102,204,0.3);
padding:20px;
margin-bottom:20px;
border-radius:8px;
transition:0.3s;
}

.message-card:hover {
transform: translateY(-5px);
border-color: var(--ruby);
box-shadow: 0 0 20px rgba(224,17,95,0.2);
}

.message-card strong {
color: var(--amethyst);
font-size:1.1rem;
}

.message-card small {
color: var(--text-muted);
display:block;
margin-top:10px;
}
</style>

</head>

<body>

<!-- NAV -->
<nav>
<a href="/">Accueil</a>
<a href="/admin/dashboard">Dashboard</a>
<a href="/admin/projects">Projets</a>
<a href="/admin/messages">Messages</a>
</nav>

<h1>📩 Messages reçus</h1>

<div class="container">

@if($messages->count())
    @foreach($messages as $message)

        <div class="message-card">
            <strong>{{ $message->name }}</strong><br>
            📧 {{ $message->email }}<br><br>

            <p>{{ $message->message }}</p>

            <small>📅 {{ $message->created_at }}</small>
        </div>

    @endforeach
@else
    <p style="text-align:center;">Aucun message pour le moment</p>
@endif

</div>

</body>
</html>