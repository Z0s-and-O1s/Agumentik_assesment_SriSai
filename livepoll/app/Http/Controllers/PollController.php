<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::where('status', 1)->get();
        return view('polls.index', compact('polls'));
    }

    public function show($id)
    {
        $poll = Poll::with('options')->find($id);
        return view('polls.show', compact('poll'));
    }

    public function adminPolls()
    {
        $polls = Poll::all();
        return view('admin.polls', compact('polls'));
    }

    public function create()
    {
        return view('admin.create_poll');
    }

    public function store(Request $request)
    {
        $pollId = Poll::insertGetId([
            'question' => $request->question,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        foreach ($request->options as $option) {
            DB::table('poll_options')->insert([
                'poll_id' => $pollId,
                'option_text' => $option,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return redirect('/admin/polls');
    }
}
