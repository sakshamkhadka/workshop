<h1>My Tasks</h1>

<form method="POST" action="/tasks">
    @csrf
    <input type="text" name="title" placeholder="New task" required>
    <button type="submit">Add</button>
</form>

<ul>
    @foreach ($tasks as $task)
        <li>{{ $task->title }}</li>
    @endforeach
</ul>
