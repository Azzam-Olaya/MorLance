<?php

namespace App\Http\Controllers\api\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'client') {
            $orders = Order::where('client_id', $user->id)->with('service.user')->get();
        } else {
            $orders = Order::whereHas('service', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with('client')->get();
        }
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $token_cost = 5;

        if ($user->tokens_balance < $token_cost) {
            return response()->json(['message' => 'Insufficient tokens.'], 402);
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($user, $service, $token_cost) {
            $order = Order::create([
                'client_id' => $user->id,
                'service_id' => $service->id,
                'amount' => $service->price,
                'status' => 'pending',
                'delivery_date' => now()->addDays($service->delivery_time),
            ]);

            // Debit tokens
            $user->decrement('tokens_balance', $token_cost);
            \App\Models\TokenTransaction::create([
                'user_id' => $user->id,
                'amount' => -$token_cost,
                'action' => 'service_buy',
                'reference_type' => 'Order',
                'reference_id' => $order->id,
            ]);

            return response()->json([
                'message' => 'Service purchased successfully',
                'order' => $order
            ], 201);
        });
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:in_progress,completed,cancelled'
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($order, $validated) {
            $order->update(['status' => $validated['status']]);

            if ($validated['status'] === 'completed') {
                // Calculate Commission (5%)
                $commission_amount = $order->amount * 0.05;
                $net_amount = $order->amount - $commission_amount;

                \App\Models\Commission::create([
                    'order_id' => $order->id,
                    'amount_gross' => $order->amount,
                    'commission_amount' => $commission_amount,
                    'amount_net' => $net_amount,
                    'status' => 'released',
                ]);

                // Update Freelancer earnings
                $freelancer = $order->service->user;
                $freelancer->increment('total_earnings', $net_amount);
            }

            return response()->json([
                'message' => 'Order status updated',
                'order' => $order
            ]);
        });
    }
}
