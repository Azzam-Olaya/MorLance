<?php

namespace App\Http\Controllers\api\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->loadCount(['applications', 'services']);
        
        return response()->json([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'level' => $user->level,
                'total_earnings' => $user->total_earnings,
            ],
            'statistics' => [
                'total_applications' => $user->applications_count,
                'active_services' => $user->services_count,
                'reviews_avg' => $user->reviewsAsReviewee()->avg('rating') ?: 0,
                'reviews_count' => $user->reviewsAsReviewee()->count(),
            ]
        ]);
    }
}
