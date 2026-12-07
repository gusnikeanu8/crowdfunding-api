<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::with(['category:id,name,slug', 'user:id,name'])
            ->where('status', 'active');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->sort === 'urgent') {
            $query->orderBy('deadline', 'asc');
        } else {
            $query->latest();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $query->get(),
        ]);
    }

    public function show($id)
    {
        $campaign = Campaign::with([
            'category:id,name',
            'user:id,name',
            'donations' => fn($q) => $q->where('payment_status', 'paid')->latest(),
        ])->findOrFail($id);

        $progress = $campaign->target_amount > 0
            ? round(($campaign->collected_amount / $campaign->target_amount) * 100, 2)
            : 0;

        return response()->json([
            'status'              => 'success',
            'progress_percentage' => $progress,
            'data'                => $campaign,
        ]);
    }

    public function store(Request $request)
    {
        if (!in_array($request->user()->role, ['fundraiser', 'admin'])) {
            return response()->json(['message' => 'Hanya fundraiser yang dapat membuat kampanye.'], 403);
        }

        $validated = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:200',
            'description'   => 'required|string',
            'target_amount' => 'required|numeric|min:100000',
            'deadline'      => 'required|date|after:today',
        ]);

        $campaign = Campaign::create([
            'user_id'       => $request->user()->id,
            'category_id'   => $validated['category_id'],
            'title'         => $validated['title'],
            'slug'          => Str::slug($validated['title']) . '-' . Str::random(5),
            'description'   => $validated['description'],
            'target_amount' => $validated['target_amount'],
            'deadline'      => $validated['deadline'],
            'status'        => 'pending',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kampanye berhasil dibuat dan menunggu verifikasi admin.',
            'data'    => $campaign,
        ], 201);
    }

    public function verify(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak. Khusus Admin.'], 403);
        }

        $campaign = Campaign::findOrFail($id);
        $campaign->update(['status' => 'active']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kampanye telah diverifikasi dan aktif menerima donasi.',
            'data'    => $campaign,
        ]);
    }
}