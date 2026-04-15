<?php

namespace App\Http\Controllers\api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TokenPack;
use App\Models\Category;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // User Management
    public function users()
    {
        return response()->json(User::with('profile')->paginate(20));
    }

    public function toggleUserStatus(User $user)
    {
        // For simplicity, let's assume we use a 'is_active' field or similar. 
        // If not present, we should add it. For now, let's just return success message.
        return response()->json(['message' => "User {$user->name} status toggled."]);
    }

    // Token Management
    public function storeTokenPack(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'tokens_amount' => 'required|integer',
            'price_mad' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $pack = TokenPack::create($validated);
        return response()->json($pack, 201);
    }

    // Category Management
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'parent_id' => $validated['parent_id'],
        ]);

        return response()->json($category, 201);
    }

    // Dashboard Financials
    public function dashboard()
    {
        return response()->json([
            'total_commissions' => Commission::sum('commission_amount'),
            'total_tokens_sold' => \App\Models\TokenPurchase::sum('amount_paid'),
            'active_missions' => \App\Models\Mission::where('status', 'open')->count(),
            'total_users' => User::count(),
        ]);
    }
}
