<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">

<style>

/* ================= ROOT ================= */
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

/* ================= RESET ================= */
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
overflow-x: hidden;
scroll-behavior: smooth;
}

/* ================= BACKGROUND ================= */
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
width: 100%;
height: 100%;
background:
radial-gradient(ellipse at 20% 20%, rgba(107, 45, 91, 0.3), transparent 50%),
radial-gradient(ellipse at 80% 80%, rgba(15, 82, 186, 0.25), transparent 50%),
radial-gradient(ellipse at 50% 50%, rgba(153, 102, 204, 0.15), transparent 70%),
var(--dark-bg);
animation: pulse 8s infinite;
}

@keyframes pulse {
0%,100%{opacity:1;}
50%{opacity:0.8;}
}

/* ================= ORBS ================= */
.orb {
position: absolute;
border-radius: 50%;
filter: blur(80px);
animation: float 20s infinite ease-in-out;
}

.orb-1{width:400px;height:400px;background:rgba(107,45,91,0.25);top:10%;left:5%;}
.orb-2{width:350px;height:350px;background:rgba(224,17,95,0.2);top:50%;right:10%;}
.orb-3{width:300px;height:300px;background:rgba(15,82,186,0.2);bottom:20%;left:25%;}

@keyframes float {
0%,100%{transform:translate(0,0);}
50%{transform:translate(30px,-30px);}
}

/* ================= NAV ================= */
nav{
display:flex;
justify-content:center;
gap:35px;
padding:25px;
background:rgba(10,10,15,0.9);
position:sticky;
top:0;
z-index:100;
backdrop-filter: blur(15px);
border-bottom:1px solid rgba(153,102,204,0.3);
}

nav a{
color:var(--text-light);
text-decoration:none;
font-weight:600;
text-transform:uppercase;
letter-spacing:2px;
transition:0.3s;
font-family:'Orbitron', sans-serif;
}

nav a:hover{
color:var(--amethyst);
}

/* ================= HEADER ================= */
.page-header{
text-align:center;
padding:80px 20px 40px;
}

.page-header h1{
font-family:'Orbitron',sans-serif;
font-size:3rem;
color:var(--amethyst);
}

/* ================= CARDS ================= */
.card{
background:rgba(13,13,21,0.8);
border:1px solid rgba(153,102,204,0.3);
padding:20px;
margin:15px 0;
border-radius:12px;
}

.project-tag{
display:inline-block;
padding:5px 10px;
background:rgba(153,102,204,0.2);
border-radius:20px;
font-size:12px;
}

/* ================= BUTTONS ================= */
.btn{
display:inline-block;
padding:10px 15px;
border:1px solid var(--amethyst);
color:var(--amethyst);
text-decoration:none;
margin-top:10px;
transition:0.3s;
}

.btn:hover{
background:var(--amethyst);
color:#000;
}

/* ================= MESSAGES ================= */
.message{
border:1px solid rgba(153,102,204,0.3);
padding:15px;
margin-top:10px;
border-radius:10px;
}

.name{color:#9966CC;font-weight:bold;}
.email{color:#888;font-size:12px;}

</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="luxury-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<!-- NAV -->
<nav>
    <a href="/admin/projects">Projets</a>
    <a href="/admin/dashboard">Dashboard</a>
</nav>

<!-- HEADER -->
<div class="page-header">
    <h1>⚙️ Admin Dashboard</h1>
</div>

<!-- PROJECTS -->
<div style="max-width:1100px;margin:auto;">

<a href="{{ route('admin.projects.create') }}" class="btn">+ Ajouter projet</a>

@foreach($projects as $project)
    <div class="card">
        <h2>{{ $project->title }}</h2>
        <p>{{ $project->description }}</p>

        <span class="project-tag">{{ $project->technologies }}</span>

        <br>

        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn">Modifier</a>

        <form method="POST" action="{{ route('admin.projects.destroy', $project->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn">Supprimer</button>
        </form>
    </div>
@endforeach

<!-- MESSAGES -->
<h1 style="margin-top:40px;">📩 Messages</h1>

@if($messages->count())

@foreach($messages as $message)
    <div class="message">
        <div class="name">{{ $message->name }}</div>
        <div class="email">{{ $message->email }}</div>
        <p>{{ $message->message }}</p>
        <small>{{ $message->created_at }}</small>
    </div>
@endforeach

@else
<p>Aucun message</p>
@endif

</div>

</body>
</html>