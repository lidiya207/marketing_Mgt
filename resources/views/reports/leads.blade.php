@extends('layouts.app')

@section('page-title', 'Lead Reports')

@section('content')
<div class="mb-4">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<!-- Lead Statistics -->
<div class="row">
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="card-body text-center">
                <div class="stat-label">Total</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="border-left-color: #0d6efd;">
            <div class="card-body text-center">
                <div class="stat-label">New</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['new'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="border-left-color: #17a2b8;">
            <div class="card-body text-center">
                <div class="stat-label">Contacted</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['contacted'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body text-center">
                <div class="stat-label">Qualified</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['qualified'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="border-left-color: #28a745;">
            <div class="card-body text-center">
                <div class="stat-label">Converted</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['converted'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body text-center">
                <div class="stat-label">Lost</div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $leadStats['lost'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Leads by Source -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Leads by Source</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Source</th>
                            <th>Count</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leadsBySource as $item)
                        <tr>
                            <td><strong>{{ ucfirst(str_replace('_', ' ', $item->source)) }}</strong></td>
                            <td><span class="badge bg-primary">{{ $item->count }}</span></td>
                            <td>
                                @php
                                    $percentage = $leadStats['total'] > 0 ? round(($item->count / $leadStats['total']) * 100, 1) : 0;
                                @endphp
                                {{ $percentage }}%
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">No data available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Leads by Campaign -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Leads by Campaign (Top 10)</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Leads</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leadsByCampaign as $campaign)
                        <tr>
                            <td>{{ Str::limit($campaign->name, 30) }}</td>
                            <td><span class="badge bg-primary">{{ $campaign->leads_count }}</span></td>
                            <td>
                                <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">No campaigns found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Conversion Rates -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Conversion Rates by Campaign</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Total Leads</th>
                                <th>Converted</th>
                                <th>Conversion Rate</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($conversionRates as $campaign)
                            <tr>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}">
                                        {{ $campaign->name }}
                                    </a>
                                </td>
                                <td><span class="badge bg-primary">{{ $campaign->leads_count }}</span></td>
                                <td><span class="badge bg-success">{{ $campaign->converted_leads_count }}</span></td>
                                <td>
                                    <span class="badge {{ $campaign->conversion_rate > 10 ? 'bg-success' : ($campaign->conversion_rate > 5 ? 'bg-warning' : 'bg-secondary') }}">
                                        {{ $campaign->conversion_rate }}%
                                    </span>
                                </td>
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
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No data available</td>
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

