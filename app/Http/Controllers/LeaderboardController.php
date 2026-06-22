<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index()
    {
        $scores = Score::orderByDesc('score')
            ->orderBy('created_at')
            ->limit(20)
            ->get(['id', 'name', 'score', 'created_at']);

        return response()->json(['data' => $scores]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:50',
            'score' => 'required|integer|min:0',
        ]);

        $score = Score::create($data);

        return response()->json(['data' => $score], 201);
    }
}
