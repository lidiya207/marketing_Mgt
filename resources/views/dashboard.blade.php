@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<!-- Page header removed -->

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Campaigns</div>
                        <div class="stat-value">{{ $stats['total_campaigns'] }}</div>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-megaphone" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Campaigns</div>
                        <div class="stat-value">{{ $stats['active_campaigns'] }}</div>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-activity" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Leads</div>
                        <div class="stat-value">{{ $stats['total_leads'] }}</div>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Converted Leads</div>
                        <div class="stat-value">{{ $stats['converted_leads'] }}</div>
                    </div>
                    <div class="text-danger">
                        <i class="bi bi-check-circle" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="row mt-3">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #6f42c1;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Products</div>
                        <div class="stat-value">{{ $stats['total_products'] }}</div>
                    </div>
                    <div class="text-purple">
                        <i class="bi bi-box-seam" style="font-size: 2.5rem; color: #6f42c1;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #20c997;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">{{ $stats['total_users'] }}</div>
                    </div>
                    <div class="text-info">
                        <i class="bi bi-person-gear" style="font-size: 2.5rem; color: #20c997;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Campaign Performance -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Active Campaign Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Total Leads</th>
                                <th>Qualified</th>
                                <th>Converted</th>
                                <th>Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaignPerformance as $campaign)
                            <tr>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="text-decoration-none">
                                        {{ $campaign->name }}
                                    </a>
                                </td>
                                <td><span class="badge bg-primary">{{ $campaign->leads_count }}</span></td>
                                <td><span class="badge bg-info">{{ $campaign->qualified_leads_count }}</span></td>
                                <td><span class="badge bg-success">{{ $campaign->converted_leads_count }}</span></td>
                                <td>
                                    @php
                                        $rate = $campaign->leads_count > 0 ? round(($campaign->converted_leads_count / $campaign->leads_count) * 100, 1) : 0;
                                    @endphp
                                    <span class="badge {{ $rate > 10 ? 'bg-success' : ($rate > 5 ? 'bg-warning' : 'bg-secondary') }}">
                                        {{ $rate }}%
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No active campaigns</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Campaigns</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($recentCampaigns as $campaign)
                    <a href="{{ route('campaigns.show', $campaign) }}" class="list-group-item list-group-item-action border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ Str::limit($campaign->name, 30) }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> {{ $campaign->creator->name }}
                                </small>
                            </div>
                            <span class="badge 
                                @if($campaign->status == 'active') bg-success
                                @elseif($campaign->status == 'draft') bg-secondary
                                @elseif($campaign->status == 'paused') bg-warning
                                @else bg-dark
                                @endif">
                                {{ ucfirst($campaign->status) }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="text-center text-muted py-3">No campaigns yet</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Leads -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Recent Leads</h5>
                <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Campaign</th>
                                <th>Status</th>
                                <th>Score</th>
                                <th>Assigned To</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLeads as $lead)
                            <tr>
                                <td>
                                    <a href="{{ route('leads.show', $lead) }}" class="text-decoration-none">
                                        {{ $lead->name }}
                                    </a>
                                </td>
                                <td>{{ $lead->email }}</td>
                                <td>
                                    <a href="{{ route('campaigns.show', $lead->campaign) }}" class="text-decoration-none">
                                        {{ Str::limit($lead->campaign->name, 25) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($lead->status == 'new') bg-primary
                                        @elseif($lead->status == 'contacted') bg-info
                                        @elseif($lead->status == 'qualified') bg-warning
                                        @elseif($lead->status == 'converted') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($lead->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($lead->score >= 70) bg-success
                                        @elseif($lead->score >= 40) bg-warning
                                        @else bg-secondary
                                        @endif">
                                        {{ $lead->score }}
                                    </span>
                                </td>
                                <td>{{ $lead->assignedUser ? $lead->assignedUser->name : 'Unassigned' }}</td>
                                <td>{{ $lead->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No leads yet</td>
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

