<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
</head>
<body>
    <h1>Ma To-Do List</h1>

    <form action="/tasks" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Nouvelle tâche">
        <button type="submit">Ajouter</button>
    </form>

    <ul>
        @foreach($tasks as $task)
            <li>
                <form action="/tasks/{{ $task->id }}/toggle" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">
                        {{ $task->completed ? '✅' : '⬜' }}
                    </button>
                </form>
                {{ $task->title }}
                <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
