<?php

namespace App\Http\Controllers\api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Welcome to Admin Dashboard',
            'stats' => [
                'total_users' => \App\Models\User::count(),
                'total_services' => \App\Models\Service::count(),
                'total_missions' => \App\Models\Mission::count(),
            ]
        ]);
    }
}
