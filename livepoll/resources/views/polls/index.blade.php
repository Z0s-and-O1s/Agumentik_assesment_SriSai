<!DOCTYPE html>
<html>
<head>
    <title>Polls</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-4">
<div class="card p-3">
<h3>Active Polls</h3>

<ul>
@foreach($polls as $poll)
<li>
    <a href="#" onclick="loadPoll({{ $poll->id }})">
        {{ $poll->question }}
    </a>
</li>
@endforeach
</ul>

<div id="pollArea"></div>

</div>
</div>

<script>
function loadPoll(id){
    $.get('/polls/' + id, function(data){
        $('#pollArea').html(data);
    });
}
</script>

</body>
</html>
