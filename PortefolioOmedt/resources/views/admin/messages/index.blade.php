<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Messages Admin</title>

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
--dark-bg-2: #0d0d15;
--text-light: #e0e0e0;
--text-muted: #888;
}

* {
margin:0;
padding:0;
box-sizing:border-box;
}

body {
font-family:'Rajdhani', sans-serif;
background: var(--dark-bg);
color: var(--text-light);
overflow-x:hidden;
}

/* BACKGROUND */
.luxury-bg {
position: fixed;
top:0;
left:0;
width:100%;
height:100%;
z-index:-1;
}

.luxury-bg::before {
content:'';
position:absolute;
width:100%;
height:100%;
background:
radial-gradient(ellipse at 20% 20%, rgb(245, 200, 3), transparent 50%),
radial-gradient(ellipse at 80% 80%, rgba(31,156,27,0.25), transparent 50%),
radial-gradient(ellipse at 50% 50%, rgba(250,124,6,0.8), transparent 70%),
var(--dark-bg);
animation: pulse 8s infinite;
}

@keyframes pulse {
0%,100%{opacity:1;}
50%{opacity:0.8;}
}

/* TITLE */
h1 {
text-align:center;
font-family:'Orbitron',sans-serif;
margin:60px 0 30px;
letter-spacing:3px;
}

/* TABLE */
table {
width:90%;
margin:auto;
border-collapse: collapse;
background: rgba(13,13,21,0.85);
border:1px solid rgba(153,102,204,0.3);
backdrop-filter: blur(10px);
border-radius: 12px;
overflow: hidden;
}

th, td {
padding:15px;
text-align:left;
border-bottom:1px solid rgba(255,255,255,0.1);
}

th {
background: rgba(30,155,30,0.2);
color: var(--amethyst);
font-family:'Orbitron',sans-serif;
text-transform:uppercase;
letter-spacing:2px;
}

tr:hover {
background: rgba(224,17,95,0.15);
transition: 0.3s;
}

/* ORBS */
.orb {
position:absolute;
border-radius:50%;
filter:blur(80px);
animation: float 20s infinite ease-in-out;
}

.orb-1{width:300px;height:300px;background:rgba(107,45,91,0.2);top:10%;left:5%;}
.orb-2{width:250px;height:250px;background:rgba(224,17,95,0.2);top:50%;right:10%;}
.orb-3{width:200px;height:200px;background:rgba(15,82,186,0.2);bottom:20%;left:25%;}

@keyframes float {
0%,100%{transform:translate(0,0);}
50%{transform:translate(30px,-30px);}
}

.empty {
text-align:center;
padding:20px;
color: var(--text-muted);
}

</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="luxury-bg">
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
</div>

<h1>📩 Messages reçus</h1>

<table>
<tr>
<th>Nom</th>
<th>Email</th>
<th>Message</th>
<th>Date</th>
</tr>

@if($messages->count())
    @foreach($messages as $msg)
        <tr>
            <td>{{ $msg->name }}</td>
            <td>{{ $msg->email }}</td>
            <td>{{ \Illuminate\Support\Str::limit($msg->message, 60) }}</td>
            <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="4" class="empty">Aucun message pour le moment</td>
    </tr>
@endif

</table>

</body>
</html>