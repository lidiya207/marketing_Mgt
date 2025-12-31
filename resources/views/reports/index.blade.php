@extends('layouts.app')

@section('page-title', 'Reports')

@section('content')
<!-- Page header removed -->

<!-- Overview Stats -->
<div class="row">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="stat-label">Total Campaigns</div>
                <div class="stat-value">{{ $stats['total_campaigns'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="stat-label">Active Campaigns</div>
                <div class="stat-value">{{ $stats['active_campaigns'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="stat-label">Total Leads</div>
                <div class="stat-value">{{ $stats['total_leads'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="stat-label">Converted Leads</div>
                <div class="stat-value">{{ $stats['converted_leads'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-megaphone text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Campaign Reports</h5>
                <p class="text-muted">View detailed campaign performance and statistics</p>
                <a href="{{ route('reports.campaigns') }}" class="btn btn-primary">View Reports</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-people text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Lead Reports</h5>
                <p class="text-muted">Analyze lead sources, status and conversion rates</p>
                <a href="{{ route('reports.leads') }}" class="btn btn-success">View Reports</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-graph-up text-warning" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Performance Reports</h5>
                <p class="text-muted">Track campaign performance metrics and ROI</p>
                <a href="{{ route('reports.performance') }}" class="btn btn-warning">View Reports</a>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Leads by Status</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        @foreach($leadsByStatus as $item)
                        <tr>
                            <td>
                                <span class="badge 
                                    @if($item->status == 'new') bg-primary
                                    @elseif($item->status == 'contacted') bg-info
                                    @elseif($item->status == 'qualified') bg-warning
                                    @elseif($item->status == 'converted') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td><strong>{{ $item->count }}</strong> leads</td>
                            <td>
                                @php
                                    $percentage = $stats['total_leads'] > 0 ? round(($item->count / $stats['total_leads']) * 100, 1) : 0;
                                @endphp
                                <span class="text-muted">{{ $percentage }}%</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Campaigns by Status</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        @foreach($campaignsByStatus as $item)
                        <tr>
                            <td>
                                <span class="badge 
                                    @if($item->status == 'active') bg-success
                                    @elseif($item->status == 'draft') bg-secondary
                                    @elseif($item->status == 'paused') bg-warning
                                    @else bg-dark
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td><strong>{{ $item->count }}</strong> campaigns</td>
                            <td>
                                @php
                                    $percentage = $stats['total_campaigns'] > 0 ? round(($item->count / $stats['total_campaigns']) * 100, 1) : 0;
                                @endphp
                                <span class="text-muted">{{ $percentage }}%</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Top Performing Campaigns -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Top Performing Campaigns</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Status</th>
                                <th>Converted Leads</th>
                                <th>Budget</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCampaigns as $campaign)
                            <tr>
                                <td><strong>{{ $campaign->name }}</strong></td>
                                <td>
                                    <span class="badge 
                                        @if($campaign->status == 'active') bg-success
                                        @elseif($campaign->status == 'draft') bg-secondary
                                        @elseif($campaign->status == 'paused') bg-warning
                                        @else bg-dark
                                        @endif">
                                        {{ ucfirst($campaign->status) }}
                                    </span>
                                </td>
                                <td><span class="badge bg-success">{{ $campaign->converted_leads_count }}</span></td>
                                <td>${{ number_format($campaign->budget ?? 0, 2) }}</td>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No campaigns found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

