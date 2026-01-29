<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function store(Request $request)
    {
        $pollId = $request->poll_id;
        $optionId = $request->option_id;
        $ip = $request->ip();

        $alreadyVoted = DB::table('votes')
            ->where('poll_id', $pollId)
            ->where('ip_address', $ip)
            ->exists();

        if ($alreadyVoted) {
            return response()->json([
                'message' => 'You have already voted from this IP.'
            ]);
        }

        DB::table('votes')->insert([
            'poll_id' => $pollId,
            'option_id' => $optionId,
            'ip_address' => $ip,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('vote_histories')->insert([
            'poll_id' => $pollId,
            'option_id' => $optionId,
            'ip_address' => $ip,
            'action' => 'voted',
            'created_at' => now(),
            'updated_at' => now()
        ]);


        return response()->json([
            'message' => 'Vote submitted successfully.'
        ]);
    }

    public function results($pollId)
        {
            $results = DB::table('votes')
                ->select('option_id', DB::raw('count(*) as total'))
                ->where('poll_id', $pollId)
                ->groupBy('option_id')
                ->get();

            return response()->json($results);
        }

        public function adminView($pollId)
    {
        $votes = DB::table('votes')
            ->where('poll_id', $pollId)
            ->get();

        return view('admin.poll', compact('votes', 'pollId'));
    }

    public function releaseIp(Request $request)
    {
        $vote = DB::table('votes')->where('id', $request->vote_id)->first();

        if ($vote) {
            DB::table('vote_histories')->insert([
                'poll_id' => $vote->poll_id,
                'option_id' => $vote->option_id,
                'ip_address' => $vote->ip_address,
                'action' => 'released',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('votes')->where('id', $vote->id)->delete();
        }

        return response()->json(['message' => 'IP released']);
    }

}
