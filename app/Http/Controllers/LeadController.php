<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display a listing of leads
     */
    public function index(Request $request)
    {
        $query = Lead::with(['campaign', 'assignedUser']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by campaign
        if ($request->has('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // If marketing staff, show only leads from their campaigns or assigned to them
        $user = auth()->user();
        if ($user->isMarketingStaff() && !$user->isAdmin()) {
            $query->where(function($q) use ($user) {
                $q->whereHas('campaign', function($query) use ($user) {
                    $query->where('created_by', $user->id);
                })->orWhere('assigned_to', $user->id);
            });
        }

        $leads = $query->orderBy('created_at', 'desc')->paginate(15);
        $campaigns = Campaign::all();

        return view('leads.index', compact('leads', 'campaigns'));
    }

    /**
     * Show the form for creating a new lead
     */
    public function create()
    {
        $campaigns = Campaign::where('status', '!=', 'completed')->get();
        $users = User::where('is_active', true)->get();
        return view('leads.create', compact('campaigns', 'users'));
    }

    /**
     * Store a newly created lead
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'notes' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'score' => 'nullable|integer|min:0|max:100',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        Lead::create($validated);

        return redirect()->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    /**
     * Display the specified lead
     */
    public function show(Lead $lead)
    {
        $lead->load(['campaign', 'assignedUser']);
        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified lead
     */
    public function edit(Lead $lead)
    {
        $campaigns = Campaign::all();
        $users = User::where('is_active', true)->get();
        return view('leads.edit', compact('lead', 'campaigns', 'users'));
    }

    /**
     * Update the specified lead
     */
    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'notes' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'score' => 'nullable|integer|min:0|max:100',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // Update contacted_at if status changed to contacted
        if ($validated['status'] === 'contacted' && $lead->status !== 'contacted') {
            $validated['contacted_at'] = now();
        }

        $lead->update($validated);

        return redirect()->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    /**
     * Remove the specified lead
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }
}

