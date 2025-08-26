<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    public function saveScore(Request $request)
    {
        DB::table('scores')->insert([
            'player' => $request->player ?? 'Guest',
            'score'  => $request->score,
            'level'  => $request->level,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function leaderboard()
    {
        $scores = DB::table('scores')
                    ->orderBy('score', 'desc')
                    ->limit(10)
                    ->get();

        return view('leaderboard', compact('scores'));
    }
}
