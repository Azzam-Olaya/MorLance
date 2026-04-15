<?php

namespace App\Http\Controllers\api\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class FreelanceSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'freelancer')->with(['profile', 'services']);

        if ($request->has('category')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        if ($request->has('min_price')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('price', '>=', $request->min_price);
            });
        }

        return response()->json($query->paginate(10));
    }

    public function show($id)
    {
        $freelancer = User::where('id', $id)
            ->where('role', 'freelancer')
            ->with(['profile', 'services', 'reviewsAsReviewee.reviewer'])
            ->firstOrFail();

        return response()->json($freelancer);
    }
}
