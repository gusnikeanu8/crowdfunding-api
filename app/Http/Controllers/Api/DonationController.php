<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function store(Request $request, $campaignId)
    {
        $campaign = Campaign::where('status', 'active')->findOrFail($campaignId);

        $validated = $request->validate([
            'donor_name' => 'required|string|max:100',
            'amount'     => 'required|numeric|min:10000',
            'message'    => 'nullable|string|max:255',
        ]);

        $donation = Donation::create([
            'campaign_id'    => $campaign->id,
            'user_id'        => auth('sanctum')->id(),
            'donor_name'     => $validated['donor_name'],
            'amount'         => $validated['amount'],
            'message'        => $validated['message'] ?? null,
            'payment_status' => 'pending',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Donasi dibuat, silakan konfirmasi pembayaran.',
            'data'    => $donation,
        ], 201);
    }

    public function confirmPayment($id)
    {
        return DB::transaction(function () use ($id) {
            $donation = Donation::lockForUpdate()->findOrFail($id);

            if ($donation->payment_status === 'paid') {
                return response()->json(['message' => 'Donasi sudah dibayar sebelumnya.'], 400);
            }

            $donation->update(['payment_status' => 'paid']);

            $campaign = Campaign::lockForUpdate()->findOrFail($donation->campaign_id);
            $campaign->collected_amount += $donation->amount;

            if ($campaign->collected_amount >= $campaign->target_amount) {
                $campaign->status = 'completed';
            }

            $campaign->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pembayaran dikonfirmasi, saldo kampanye diperbarui.',
                'data'    => $donation,
            ]);
        });
    }
}