@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body text-center">
                    <h5>Welcome!</h5>
                    <p>Click below to view active polls.</p>

                    <a href="/polls" class="btn btn-primary">
                        Go to Polls
                    </a>

                    <hr>

                    <h6>Admin</h6>
                    <a href="/admin/polls" class="btn btn-outline-dark btn-sm">
                        Admin Panel
                    </a>


                </div>
            </div>
        </div>
    </div>
</div>

@endsection
