<div class="container mt-4">
    <div class="card p-3">

        <h4>Create New Poll</h4>

        <form method="POST" action="/admin/poll/store">
            @csrf

            <div class="mb-3">
                <label>Poll Question</label>
                <input type="text" name="question" class="form-control" required>
            </div>

            <label>Options</label>

            <div id="options">
                <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1" required>
                <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2" required>
            </div>

            <button type="button" onclick="addOption()" class="btn btn-sm btn-secondary mb-3">
                Add Option
            </button>

            <br>

            <button type="submit" class="btn btn-dark">
                Create Poll
            </button>
        </form>

    </div>
</div>

<script>
function addOption() {
    var div = document.createElement('div');
    div.innerHTML = '<input type="text" name="options[]" class="form-control mb-2" placeholder="Another option" required>';
    document.getElementById('options').appendChild(div);
}
</script>
