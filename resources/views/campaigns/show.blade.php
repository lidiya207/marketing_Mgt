@extends('layouts.app')

@section('page-title', 'Campaign Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Campaigns
    </a>
    <div>
        <h2 class="d-inline-block me-3">{{ $campaign->name }}</h2>
        <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
    </div>
</div>

<!-- Campaign Stats -->
<div class="row">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="stat-label">Total Leads</div>
                <div class="stat-value">{{ $stats['total_leads'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="stat-label">New Leads</div>
                <div class="stat-value">{{ $stats['new_leads'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="stat-label">Converted</div>
                <div class="stat-value">{{ $stats['converted_leads'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="stat-label">Conversion Rate</div>
                <div class="stat-value">{{ $stats['conversion_rate'] }}%</div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Campaign Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="180">Product:</th>
                            <td>{{ $campaign->product ? $campaign->product->name : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Budget:</th>
                            <td><strong>${{ number_format($campaign->budget ?? 0, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Start Date:</th>
                            <td>{{ $campaign->start_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>End Date:</th>
                            <td>{{ $campaign->end_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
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
                        </tr>
                        <tr>
                            <th>Target Audience:</th>
                            <td>{{ $campaign->target_audience ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Channels:</th>
                            <td>{{ $campaign->channels ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Created By:</th>
                            <td>{{ $campaign->creator->name }}</td>
                        </tr>
                        <tr>
                            <th>Created:</th>
                            <td>{{ $campaign->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $campaign->description ?? 'No description provided' }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('campaigns.leads', $campaign) }}" class="btn btn-primary">
                        <i class="bi bi-people me-2"></i>View All Leads
                    </a>
                    <a href="{{ route('leads.create') }}?campaign_id={{ $campaign->id }}" class="btn btn-success">
                        <i class="bi bi-plus-lg me-2"></i>Add Lead
                    </a>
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
                <h5 class="mb-0">Recent Leads</h5>
                <a href="{{ route('campaigns.leads', $campaign) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Status</th>
                                <th>Score</th>
                                <th>Assigned To</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaign->leads()->latest()->limit(10)->get() as $lead)
                            <tr>
                                <td><a href="{{ route('leads.show', $lead) }}">{{ $lead->name }}</a></td>
                                <td>{{ $lead->email }}</td>
                                <td>{{ $lead->company ?? 'N/A' }}</td>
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
                                <td><span class="badge bg-secondary">{{ $lead->score }}</span></td>
                                <td>{{ $lead->assignedUser ? $lead->assignedUser->name : 'Unassigned' }}</td>
                                <td>{{ $lead->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No leads yet</td>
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

