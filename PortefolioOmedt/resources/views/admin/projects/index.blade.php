<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Projets</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">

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

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background: var(--dark-bg);
color: var(--text-light);
font-family:'Rajdhani',sans-serif;
padding:40px;
}

/* TITLE */
h1{
text-align:center;
font-family:'Orbitron',sans-serif;
margin-bottom:30px;
letter-spacing:3px;
}

/* ADD BUTTON */
a{
display:inline-block;
margin-bottom:20px;
padding:10px 15px;
background: var(--amethyst);
color:black;
text-decoration:none;
font-weight:bold;
border-radius:3px;
transition:0.3s;
}

a:hover{
opacity:0.8;
}

/* TABLE */
table{
width:100%;
border-collapse: collapse;
background: rgba(13,13,21,0.85);
border:1px solid rgba(153,102,204,0.3);
backdrop-filter: blur(10px);
}

th, td{
padding:15px;
border-bottom:1px solid rgba(255,255,255,0.1);
text-align:left;
vertical-align: middle;
}

th{
background: rgba(107,45,91,0.4);
font-family:'Orbitron',sans-serif;
text-transform:uppercase;
letter-spacing:2px;
color: var(--amethyst);
}

tr:hover{
background: rgba(224,17,95,0.1);
}

/* IMAGE */
.project-img {
width: 70px;
height: 70px;
object-fit: cover;
border-radius: 8px;
border: 2px solid var(--amethyst);
}

/* ACTION */
.edit{
background:#0F52BA;
color:white;
padding:8px 12px;
text-decoration:none;
display:inline-block;
margin-right:5px;
border-radius:3px;
}

.delete{
background:#E0115F;
color:white;
padding:8px 12px;
border:none;
cursor:pointer;
border-radius:3px;
}

/* ORBS */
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

</style>
</head>

<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<h1>🛠 Admin - Projets</h1>

<a href="{{ route('admin.projects.create') }}">+ Ajouter un projet</a>

<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Titre</th>
<th>Actions</th>
</tr>

@foreach($projects as $project)
<tr>
<td>{{ $project->id }}</td>

<td>
@if($project->image)
    <img src="{{ asset('uploads/'.$project->image) }}" class="project-img">
@else
    ❌
@endif
</td>

<td>{{ $project->title }}</td>

<td>

<a class="edit" href="{{ route('admin.projects.edit', $project->id) }}">Edit</a>

<form method="POST" action="{{ route('admin.projects.destroy', $project->id) }}" style="display:inline;">
@csrf
@method('DELETE')
<button class="delete">Delete</button>
</form>

</td>
</tr>
@endforeach

</table>

</body>
</html>