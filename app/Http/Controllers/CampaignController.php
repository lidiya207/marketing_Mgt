<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Display a listing of campaigns
     */
    public function index(Request $request)
    {
        $query = Campaign::with(['product', 'creator']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('target_audience', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // If marketing staff, show only their campaigns
        $user = auth()->user();
        if ($user->isMarketingStaff() && !$user->isAdmin()) {
            $query->where('created_by', $user->id);
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new campaign
     */
    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return view('campaigns.create', compact('products'));
    }

    /**
     * Store a newly created campaign
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,active,paused,completed',
            'target_audience' => 'nullable|string|max:255',
            'channels' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        Campaign::create($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully.');
    }

    /**
     * Display the specified campaign
     */
    public function show(Campaign $campaign)
    {
        $campaign->load(['product', 'creator', 'leads', 'performance']);
        
        // Calculate statistics
        $stats = [
            'total_leads' => $campaign->leads()->count(),
            'new_leads' => $campaign->leads()->where('status', 'new')->count(),
            'qualified_leads' => $campaign->leads()->where('status', 'qualified')->count(),
            'converted_leads' => $campaign->leads()->where('status', 'converted')->count(),
            'conversion_rate' => $campaign->conversion_rate,
        ];

        return view('campaigns.show', compact('campaign', 'stats'));
    }

    /**
     * Show the form for editing the specified campaign
     */
    public function edit(Campaign $campaign)
    {
        $products = Product::where('is_active', true)->get();
        return view('campaigns.edit', compact('campaign', 'products'));
    }

    /**
     * Update the specified campaign
     */
    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,active,paused,completed',
            'target_audience' => 'nullable|string|max:255',
            'channels' => 'nullable|string',
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign updated successfully.');
    }

    /**
     * Remove the specified campaign
     */
    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }

    /**
     * Show leads for a specific campaign
     */
    public function showLeads(Campaign $campaign)
    {
        $leads = $campaign->leads()->with('assignedUser')->paginate(15);
        return view('campaigns.leads', compact('campaign', 'leads'));
    }
}

