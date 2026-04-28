<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        .card {
            background: #1e293b;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
        }

        a {
            color: #38bdf8;
            margin-right: 10px;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .delete {
            background: red;
            color: white;
        }

        .edit {
            background: orange;
            color: white;
        }

        .add {
            background: green;
            color: white;
            padding: 10px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .message {
            border: 1px solid #334155;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
        }

        .name { color: #38bdf8; font-weight: bold; }
        .email { color: #94a3b8; font-size: 12px; }
        .text { margin-top: 5px; }
    </style>
</head>

<body>

<h1>⚙️ Dashboard Admin</h1>

<!-- ===================== PROJECTS ===================== -->

<a href="{{ route('admin.projects.create') }}" class="add">+ Ajouter un projet</a>

@foreach($projects as $project)
    <div class="card">

        <h2>{{ $project->title }}</h2>
        <p>{{ $project->description }}</p>
        <p>Technologies : {{ $project->technologies }}</p>
        <p>Promotion : {{ $project->promotion }}</p>

        <a href="{{ $project->github_link }}" target="_blank">GitHub</a>
        <a href="{{ $project->video_link }}" target="_blank">Vidéo</a>

        <br><br>

        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn edit">
            ✏️ Modifier
        </a>

        <form method="POST" action="{{ route('admin.projects.destroy', $project->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn delete" onclick="return confirm('Supprimer ce projet ?')">
                🗑️ Supprimer
            </button>
        </form>

    </div>
@endforeach

<!-- ===================== MESSAGES ===================== -->

<h1>📩 Messages</h1>

@if($messages->count())

    @foreach($messages as $message)
        <div class="message">

            <div class="name">{{ $message->name }}</div>
            <div class="email">{{ $message->email }}</div>

            <div class="text">
                {{ $message->message }}
            </div>

            <small>{{ $message->created_at->format('d/m/Y H:i') }}</small>

        </div>
    @endforeach

@else

    <p style="text-align:center;">Aucun message pour le moment.</p>

@endif

</body>
</html>