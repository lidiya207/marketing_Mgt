<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Statistics
        $stats = [
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'total_leads' => Lead::count(),
            'converted_leads' => Lead::where('status', 'converted')->count(),
        ];

        // Admin can see all data
        if ($user->isAdmin()) {
            $stats['total_products'] = Product::count();
            $stats['total_users'] = User::count();
        }

        // Recent campaigns
        $recentCampaigns = Campaign::with(['product', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent leads
        $recentLeads = Lead::with(['campaign', 'assignedUser'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Campaign performance
        $campaignPerformance = Campaign::select('campaigns.*')
            ->withCount([
                'leads',
                'leads as qualified_leads_count' => function($query) {
                    $query->where('status', 'qualified');
                },
                'leads as converted_leads_count' => function($query) {
                    $query->where('status', 'converted');
                }
            ])
            ->where('status', 'active')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentCampaigns', 'recentLeads', 'campaignPerformance'));
    }
}

