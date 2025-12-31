@extends('layouts.app')

@section('page-title', 'Campaigns')

@section('content')
<div class="page-header d-flex justify-content-end align-items-center">
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Create Campaign
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('campaigns.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" class="form-control" name="search" placeholder="Search campaigns..." value="{{ request('search') }}">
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
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Product</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $campaign)
                    <tr>
                        <td>{{ $campaign->id }}</td>
                        <td><strong>{{ $campaign->name }}</strong></td>
                        <td>{{ $campaign->product ? $campaign->product->name : 'N/A' }}</td>
                        <td>{{ $campaign->start_date->format('M d, Y') }}</td>
                        <td>{{ $campaign->end_date->format('M d, Y') }}</td>
                        <td>${{ number_format($campaign->budget ?? 0, 2) }}</td>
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
                        <td>{{ $campaign->creator->name }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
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

