<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function store(Request $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        if ($campaign->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Anda bukan pemilik kampanye ini.'], 403);
        }

        $validated = $request->validate([
            'amount'      => 'required|numeric|min:50000',
            'description' => 'required|string|max:500',
            'proof_url'   => 'nullable|url',
        ]);

        $totalWithdrawn = $campaign->withdrawals()
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        $remainingBalance = $campaign->collected_amount - $totalWithdrawn;

        if ($validated['amount'] > $remainingBalance) {
            return response()->json([
                'message'           => 'Saldo tidak mencukupi untuk penarikan ini.',
                'remaining_balance' => $remainingBalance,
            ], 422);
        }

        $withdrawal = Withdrawal::create([
            'campaign_id' => $campaign->id,
            'amount'      => $validated['amount'],
            'description' => $validated['description'],
            'proof_url'   => $validated['proof_url'] ?? null,
            'status'      => 'pending',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan pencairan dana berhasil dikirim.',
            'data'    => $withdrawal,
        ], 201);
    }

    public function approve(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak. Khusus Admin.'], 403);
        }

        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update(['status' => 'approved']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pencairan dana telah disetujui.',
            'data'    => $withdrawal,
        ]);
    }

    public function transparency($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        $approvedWithdrawals = $campaign->withdrawals()
            ->where('status', 'approved')
            ->latest()
            ->get();

        $totalWithdrawn = $approvedWithdrawals->sum('amount');
        $remainingBalance = $campaign->collected_amount - $totalWithdrawn;
        $progress = $campaign->target_amount > 0
            ? round(($campaign->collected_amount / $campaign->target_amount) * 100, 2)
            : 0;

        return response()->json([
            'status' => 'success',
            'data'   => [
                'campaign_id'       => $campaign->id,
                'title'             => $campaign->title,
                'financial_summary' => [
                    'target_amount'       => (float) $campaign->target_amount,
                    'collected_amount'    => (float) $campaign->collected_amount,
                    'total_withdrawn'     => (float) $totalWithdrawn,
                    'remaining_balance'   => (float) $remainingBalance,
                    'progress_percentage' => $progress,
                ],
                'disbursement_history' => $approvedWithdrawals,
            ],
        ]);
    }
}