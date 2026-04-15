<?php

namespace App\Http\Controllers\api\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Mission;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        return response()->json($request->user()->applications()->with('mission')->get());
    }

    public function store(Request $request, Mission $mission)
    {
        $validated = $request->validate([
            'cover_letter' => 'required|string',
            'bid_amount' => 'required|numeric|min:0',
        ]);

        if ($mission->status !== 'open') {
            return response()->json(['message' => 'This mission is no longer open for applications'], 400);
        }

        $application = $mission->applications()->create([
            'freelancer_id' => $request->user()->id,
            'cover_letter' => $validated['cover_letter'],
            'bid_amount' => $validated['bid_amount'],
        ]);

        return response()->json([
            'message' => 'Application submitted successfully',
            'application' => $application
        ], 201);
    }

    public function cancel(Request $request, Application $application)
    {
        if ($application->freelancer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $application->delete();
        return response()->json(['message' => 'Application canceled successfully']);
    }
}
