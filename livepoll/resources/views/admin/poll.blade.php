<div class="container mt-4">
    <div class="card p-3">
        <h4>Admin – Voted IPs</h4>

<table border="1" cellpadding="5">
<tr>
    <th>IP Address</th>
    <th>Option</th>
    <th>Action</th>
</tr>

@foreach($votes as $vote)
<tr>
    <td>{{ $vote->ip_address }}</td>
    <td>{{ $vote->option_id }}</td>
    <td>
        <button onclick="release({{ $vote->id }})">Release</button>
    </td>
</tr>
@endforeach
</table>

<hr>
<h4>Vote History</h4>

<table border="1" cellpadding="5">
<tr>
    <th>IP</th>
    <th>Option</th>
    <th>Action</th>
    <th>Time</th>
</tr>

@foreach(
    \Illuminate\Support\Facades\DB::table('vote_histories')
        ->where('poll_id', $pollId)
        ->orderBy('created_at')
        ->get() as $history
)
<tr>
    <td>{{ $history->ip_address }}</td>
    <td>{{ $history->option_id }}</td>
    <td>{{ $history->action }}</td>
    <td>{{ $history->created_at }}</td>
</tr>
@endforeach
</table>

<div id="msg"></div>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function release(id) {
    $.ajax({
        url: '/admin/release',
        method: 'POST',
        data: { vote_id: id },
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#msg').html(res.message);
            location.reload();
        }
    });
}
</script>
