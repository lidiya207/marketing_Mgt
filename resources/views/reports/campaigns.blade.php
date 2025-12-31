@extends('layouts.app')

@section('page-title', 'Campaign Reports')

@section('content')
<div class="mb-4">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('reports.campaigns') }}" class="row g-3">
            <div class="col-md-3">
                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}" placeholder="Start Date">
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}" placeholder="End Date">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="paused" {{ request('status') == 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter me-2"></i>Apply Filters
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Total Leads</th>
                        <th>New</th>
                        <th>Qualified</th>
                        <th>Converted</th>
                        <th>Conversion Rate</th>
                        <th>Budget</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $campaign)
                    <tr>
                        <td>
                            <a href="{{ route('campaigns.show', $campaign) }}">
                                {{ $campaign->name }}
                            </a>
                        </td>
                        <td>{{ $campaign->product ? $campaign->product->name : 'N/A' }}</td>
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
                        <td><span class="badge bg-primary">{{ $campaign->leads_count }}</span></td>
                        <td><span class="badge bg-info">{{ $campaign->new_leads_count }}</span></td>
                        <td><span class="badge bg-warning">{{ $campaign->qualified_leads_count }}</span></td>
                        <td><span class="badge bg-success">{{ $campaign->converted_leads_count }}</span></td>
                        <td>
                            @php
                                $rate = $campaign->leads_count > 0 ? round(($campaign->converted_leads_count / $campaign->leads_count) * 100, 1) : 0;
                            @endphp
                            <span class="badge {{ $rate > 10 ? 'bg-success' : ($rate > 5 ? 'bg-warning' : 'bg-secondary') }}">
                                {{ $rate }}%
                            </span>
                        </td>
                        <td>${{ number_format($campaign->budget ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No campaigns found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($campaigns->hasPages())
    <div class="card-footer">
        {{ $campaigns->links() }}
    </div>
    @endif
</div>
@endsection

