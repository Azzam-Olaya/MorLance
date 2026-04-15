<?php

namespace App\Http\Controllers\api\Client;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    public function index()
    {
        return response()->json(Mission::with('client')->where('status', 'open')->get());
    }

    public function show(Mission $mission)
    {
        return response()->json($mission->load('client', 'applications.freelancer'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $token_cost = 10;

        if ($user->tokens_balance < $token_cost) {
            return response()->json(['message' => 'Insufficient tokens. Please buy a pack.'], 402);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:0',
            'deadline' => 'nullable|date',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($user, $validated, $token_cost) {
            $mission = $user->missions()->create($validated);

            // Debit tokens
            $user->decrement('tokens_balance', $token_cost);
            \App\Models\TokenTransaction::create([
                'user_id' => $user->id,
                'amount' => -$token_cost,
                'action' => 'mission_post',
                'reference_type' => 'Mission',
                'reference_id' => $mission->id,
            ]);

            return response()->json($mission, 201);
        });
    }
}
