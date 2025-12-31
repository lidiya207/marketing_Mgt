<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\CampaignPerformance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        // Overview statistics
        $stats = [
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'total_leads' => Lead::count(),
            'converted_leads' => Lead::where('status', 'converted')->count(),
            'total_budget' => Campaign::sum('budget'),
        ];

        // Leads by status
        $leadsByStatus = Lead::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Campaigns by status
        $campaignsByStatus = Campaign::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Top performing campaigns
        $topCampaigns = Campaign::withCount(['leads as converted_leads_count' => function($query) {
                $query->where('status', 'converted');
            }])
            ->orderBy('converted_leads_count', 'desc')
            ->limit(5)
            ->get();

        return view('reports.index', compact('stats', 'leadsByStatus', 'campaignsByStatus', 'topCampaigns'));
    }

    /**
     * Display campaign reports
     */
    public function campaigns(Request $request)
    {
        $query = Campaign::with(['product', 'creator'])
            ->withCount([
                'leads',
                'leads as new_leads_count' => function($q) {
                    $q->where('status', 'new');
                },
                'leads as qualified_leads_count' => function($q) {
                    $q->where('status', 'qualified');
                },
                'leads as converted_leads_count' => function($q) {
                    $q->where('status', 'converted');
                }
            ]);

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('reports.campaigns', compact('campaigns'));
    }

    /**
     * Display lead reports
     */
    public function leads(Request $request)
    {
        // Leads statistics
        $leadStats = [
            'total' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'contacted' => Lead::where('status', 'contacted')->count(),
            'qualified' => Lead::where('status', 'qualified')->count(),
            'converted' => Lead::where('status', 'converted')->count(),
            'lost' => Lead::where('status', 'lost')->count(),
        ];

        // Leads by source
        $leadsBySource = Lead::select('source', DB::raw('count(*) as count'))
            ->whereNotNull('source')
            ->groupBy('source')
            ->orderBy('count', 'desc')
            ->get();

        // Leads by campaign
        $leadsByCampaign = Campaign::withCount('leads')
            ->orderBy('leads_count', 'desc')
            ->limit(10)
            ->get();

        // Conversion rate by campaign
        $conversionRates = Campaign::select('campaigns.*')
            ->withCount([
                'leads',
                'leads as converted_leads_count' => function($query) {
                    $query->where('status', 'converted');
                }
            ])
            ->having('leads_count', '>', 0)
            ->get()
            ->map(function($campaign) {
                $campaign->conversion_rate = $campaign->leads_count > 0 
                    ? round(($campaign->converted_leads_count / $campaign->leads_count) * 100, 2) 
                    : 0;
                return $campaign;
            })
            ->sortByDesc('conversion_rate')
            ->take(10);

        return view('reports.leads', compact('leadStats', 'leadsBySource', 'leadsByCampaign', 'conversionRates'));
    }

    /**
     * Display performance reports
     */
    public function performance(Request $request)
    {
        $campaignId = $request->get('campaign_id');
        
        $campaigns = Campaign::all();
        
        if ($campaignId) {
            $campaign = Campaign::findOrFail($campaignId);
            
            // Get performance data
            $performanceData = CampaignPerformance::where('campaign_id', $campaignId)
                ->orderBy('date', 'desc')
                ->limit(30)
                ->get();

            // Calculate totals
            $totals = [
                'impressions' => $performanceData->sum('impressions'),
                'clicks' => $performanceData->sum('clicks'),
                'conversions' => $performanceData->sum('conversions'),
                'cost' => $performanceData->sum('cost'),
                'revenue' => $performanceData->sum('revenue'),
            ];

            // Calculate averages
            $totals['avg_ctr'] = $totals['impressions'] > 0 
                ? round(($totals['clicks'] / $totals['impressions']) * 100, 2) 
                : 0;
            
            $totals['avg_conversion_rate'] = $totals['clicks'] > 0 
                ? round(($totals['conversions'] / $totals['clicks']) * 100, 2) 
                : 0;
            
            $totals['roi'] = $totals['cost'] > 0 
                ? round((($totals['revenue'] - $totals['cost']) / $totals['cost']) * 100, 2) 
                : 0;

            return view('reports.performance', compact('campaigns', 'campaign', 'performanceData', 'totals'));
        }

        return view('reports.performance', compact('campaigns'));
    }
}

