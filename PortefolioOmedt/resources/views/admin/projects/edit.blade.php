<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Projet</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">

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
--text-light: #e0e0e0;
--text-muted: #888;
}

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background: var(--dark-bg);
color: var(--text-light);
font-family:'Rajdhani',sans-serif;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
overflow-x:hidden;
}

/* BACKGROUND ORBS */
.orb{
position:fixed;
border-radius:50%;
filter:blur(80px);
z-index:-1;
animation: float 20s infinite ease-in-out;
}

.orb-1{width:300px;height:300px;background:rgba(107,45,91,0.2);top:10%;left:5%;}
.orb-2{width:250px;height:250px;background:rgba(224,17,95,0.2);top:50%;right:10%;}
.orb-3{width:200px;height:200px;background:rgba(15,82,186,0.2);bottom:20%;left:25%;}

@keyframes float{
0%,100%{transform:translate(0,0);}
50%{transform:translate(30px,-30px);}
}

/* FORM CARD */
form{
background: rgba(13,13,21,0.9);
padding:40px;
border-radius:5px;
border:1px solid rgba(153,102,204,0.3);
width:500px;
backdrop-filter: blur(10px);
}

/* TITLE */
h1{
position:absolute;
top:30px;
font-family:'Orbitron',sans-serif;
letter-spacing:3px;
}

/* INPUTS */
input, textarea{
width:100%;
padding:12px;
margin-bottom:15px;
background: rgba(0,0,0,0.4);
border:1px solid rgba(153,102,204,0.3);
color: var(--text-light);
font-family:'Rajdhani',sans-serif;
outline:none;
transition:0.3s;
}

input:focus, textarea:focus{
border-color: var(--ruby);
box-shadow:0 0 10px rgba(224,17,95,0.4);
}

/* TEXTAREA */
textarea{
min-height:120px;
resize:none;
}

/* BUTTON */
button{
width:100%;
padding:12px;
border:none;
background: var(--emerald);
color:black;
font-weight:bold;
font-family:'Orbitron',sans-serif;
cursor:pointer;
transition:0.3s;
letter-spacing:2px;
}

button:hover{
background: var(--emerald-dark);
transform:scale(1.02);
}

</style>
</head>

<body>

<!-- BACKGROUND -->
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<h1>✏ Modifier projet</h1>

<form method="POST" action="{{ route('admin.projects.update', $project->id) }}">
@csrf
@method('PUT')

<input type="text" name="title" value="{{ $project->title }}" placeholder="Titre">

<textarea name="description" placeholder="Description">{{ $project->description }}</textarea>

<input type="text" name="technologies" value="{{ $project->technologies }}" placeholder="Technologies">

<button type="submit">Modifier</button>

</form>

</body>
</html>