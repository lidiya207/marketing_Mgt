@extends('layouts.app')

@section('page-title', 'Performance Reports')

@section('content')
<div class="mb-4">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('reports.performance') }}" class="row g-3 align-items-center">
            <div class="col-md-8">
                <select name="campaign_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Select Campaign --</option>
                    @foreach($campaigns as $camp)
                        <option value="{{ $camp->id }}" {{ request('campaign_id') == $camp->id ? 'selected' : '' }}>
                            {{ $camp->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-graph-up me-2"></i>View Performance
                </button>
            </div>
        </form>
    </div>
    
    @if(isset($campaign))
    <div class="card-body">
        <h5 class="mb-4">Performance Data for: <strong>{{ $campaign->name }}</strong></h5>
        
        <!-- Performance Metrics -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">Impressions</div>
                        <div class="stat-value" style="font-size: 1.3rem;">{{ number_format($totals['impressions']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">Clicks</div>
                        <div class="stat-value" style="font-size: 1.3rem;">{{ number_format($totals['clicks']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">Conversions</div>
                        <div class="stat-value" style="font-size: 1.3rem;">{{ number_format($totals['conversions']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">Avg CTR</div>
                        <div class="stat-value" style="font-size: 1.3rem;">{{ $totals['avg_ctr'] }}%</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">Conv Rate</div>
                        <div class="stat-value" style="font-size: 1.3rem;">{{ $totals['avg_conversion_rate'] }}%</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-label">ROI</div>
                        <div class="stat-value" style="font-size: 1.3rem; color: {{ $totals['roi'] > 0 ? '#28a745' : '#dc3545' }};">
                            {{ $totals['roi'] }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Financial Summary -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Cost Analysis</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Total Cost:</th>
                                <td class="text-end"><strong class="text-danger">${{ number_format($totals['cost'], 2) }}</strong></td>
                            </tr>
                            <tr>
                                <th>Total Revenue:</th>
                                <td class="text-end"><strong class="text-success">${{ number_format($totals['revenue'], 2) }}</strong></td>
                            </tr>
                            <tr>
                                <th>Net Profit:</th>
                                <td class="text-end">
                                    <strong class="{{ ($totals['revenue'] - $totals['cost']) > 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($totals['revenue'] - $totals['cost'], 2) }}
                                    </strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Efficiency Metrics</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Cost per Click:</th>
                                <td class="text-end">
                                    <strong>${{ $totals['clicks'] > 0 ? number_format($totals['cost'] / $totals['clicks'], 2) : '0.00' }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Cost per Conversion:</th>
                                <td class="text-end">
                                    <strong>${{ $totals['conversions'] > 0 ? number_format($totals['cost'] / $totals['conversions'], 2) : '0.00' }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Revenue per Conversion:</th>
                                <td class="text-end">
                                    <strong>${{ $totals['conversions'] > 0 ? number_format($totals['revenue'] / $totals['conversions'], 2) : '0.00' }}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance Table -->
        @if($performanceData->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Impressions</th>
                        <th>Clicks</th>
                        <th>CTR</th>
                        <th>Conversions</th>
                        <th>Conv Rate</th>
                        <th>Cost</th>
                        <th>Revenue</th>
                        <th>ROI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($performanceData as $data)
                    <tr>
                        <td>{{ $data->date->format('M d, Y') }}</td>
                        <td>{{ number_format($data->impressions) }}</td>
                        <td>{{ number_format($data->clicks) }}</td>
                        <td><span class="badge bg-info">{{ $data->ctr }}%</span></td>
                        <td>{{ number_format($data->conversions) }}</td>
                        <td><span class="badge bg-warning">{{ $data->conversion_rate }}%</span></td>
                        <td class="text-danger">${{ number_format($data->cost, 2) }}</td>
                        <td class="text-success">${{ number_format($data->revenue, 2) }}</td>
                        <td>
                            <span class="badge {{ $data->roi > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $data->roi }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            No performance data available for this campaign yet.
        </div>
        @endif
    </div>
    @else
    <div class="card-body">
        <div class="text-center text-muted py-5">
            <i class="bi bi-graph-up" style="font-size: 4rem;"></i>
            <h5 class="mt-3">Select a Campaign</h5>
            <p>Please select a campaign from the dropdown above to view its performance metrics.</p>
        </div>
    </div>
    @endif
</div>
@endsection

