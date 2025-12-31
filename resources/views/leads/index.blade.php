@extends('layouts.app')

@section('page-title', 'Leads')

@section('content')
<div class="page-header d-flex justify-content-end align-items-center">
    <a href="{{ route('leads.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Lead
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('leads.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Search leads..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="qualified" {{ request('status') == 'qualified' ? 'selected' : '' }}>Qualified</option>
                    <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                    <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="campaign_id" class="form-select">
                    <option value="">All Campaigns</option>
                    @foreach($campaigns as $camp)
                        <option value="{{ $camp->id }}" {{ request('campaign_id') == $camp->id ? 'selected' : '' }}>
                            {{ $camp->name }}
                        </option>
                    @endforeach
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
                        <th>Email</th>
                        <th>Company</th>
                        <th>Campaign</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Assigned To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td>{{ $lead->id }}</td>
                        <td><strong>{{ $lead->name }}</strong></td>
                        <td>{{ $lead->email }}</td>
                        <td>{{ $lead->company ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('campaigns.show', $lead->campaign) }}" class="text-decoration-none">
                                {{ Str::limit($lead->campaign->name, 30) }}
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
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline" 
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
                        <td colspan="9" class="text-center text-muted py-4">No leads found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($leads->hasPages())
    <div class="card-footer">
        {{ $leads->links() }}
    </div>
    @endif
</div>
@endsection

