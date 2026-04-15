<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\TokenPack;
use App\Models\TokenPurchase;
use App\Models\TokenTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TokenController extends Controller
{
    public function getPacks()
    {
        return response()->json(TokenPack::where('is_active', true)->get());
    }

    public function buyPack(Request $request)
    {
        $validated = $request->validate([
            'token_pack_id' => 'required|exists:token_packs,id',
        ]);

        $pack = TokenPack::findOrFail($validated['token_pack_id']);
        $user = $request->user();

        return DB::transaction(function () use ($pack, $user) {
            // Simulate payment success
            $purchase = TokenPurchase::create([
                'user_id' => $user->id,
                'token_pack_id' => $pack->id,
                'amount_paid' => $pack->price_mad,
                'status' => 'completed',
            ]);

            TokenTransaction::create([
                'user_id' => $user->id,
                'amount' => $pack->tokens_amount,
                'action' => 'purchase',
                'reference_type' => 'TokenPurchase',
                'reference_id' => $purchase->id,
            ]);

            $user->increment('tokens_balance', $pack->tokens_amount);

            return response()->json([
                'message' => 'Tokens purchased successfully',
                'new_balance' => $user->tokens_balance
            ]);
        });
    }

    public function getBalance(Request $request)
    {
        return response()->json([
            'tokens_balance' => $request->user()->tokens_balance,
            'transactions' => $request->user()->tokenTransactions()->latest()->take(10)->get()
        ]);
    }
}
