<h4>{{ $poll->question }}</h4>

<form id="voteForm">
@foreach($poll->options as $option)
    <div>
        <input type="radio" name="option_id" value="{{ $option->id }}">
        {{ $option->option_text }}
    </div>
@endforeach

<input type="hidden" name="poll_id" value="{{ $poll->id }}">

<br>
<button type="button" onclick="submitVote()">Vote</button>
</form>

<hr>
<h5>Live Results</h5>
<div id="results"></div>


<div id="voteMessage"></div>

<script>
function submitVote() {
    $.ajax({
        url: '/vote',
        method: 'POST',
        data: $('#voteForm').serialize(),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#voteMessage').html(res.message);
        }
    });
}

function loadResults() {
    $.get('/poll-results/{{ $poll->id }}', function(data) {
        let html = '';
        data.forEach(function(item) {
            html += '<div>Option ' + item.option_id + ' : ' + item.total + ' votes</div>';
        });
        $('#results').html(html);
    });
}

setInterval(loadResults, 1000);
</script>
