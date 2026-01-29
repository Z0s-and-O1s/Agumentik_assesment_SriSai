<div class="container mt-4">
    <div class="card p-3">

        <h4>Admin – All Polls</h4>

        <ul>
        @foreach($polls as $poll)
            <li>
                {{ $poll->question }}
                <a href="/admin/poll/{{ $poll->id }}">Manage</a>
            </li>
        @endforeach
        </ul>

        <a href="/admin/poll/create">Create New Poll</a>
        <hr>

    </div>
</div>
