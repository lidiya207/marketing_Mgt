@extends('layouts.app')

@section('page-title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Users
    </a>
    <div>
        <h2 class="d-inline-block me-3">{{ $user->name }}</h2>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Edit User
        </a>
        @if($user->id != auth()->id())
        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Are you sure you want to delete this user?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i>Delete
            </button>
        </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person-circle text-primary" style="font-size: 5rem;"></i>
                <h4 class="mt-3">{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-primary' }} mb-2">
                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
                <br>
                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">User ID</label>
                    <div class="fw-bold">#{{ $user->id }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Created</label>
                    <div class="fw-bold">{{ $user->created_at->format('M d, Y h:i A') }}</div>
                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-bold">{{ $user->updated_at->format('M d, Y h:i A') }}</div>
                    <small class="text-muted">{{ $user->updated_at->diffForHumans() }}</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-megaphone me-2"></i>Campaigns Created ({{ $user->campaigns->count() }})</h5>
            </div>
            <div class="card-body">
                @if($user->campaigns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign Name</th>
                                <th>Product</th>
                                <th>Status</th>
                                <th>Budget</th>
                                <th>Leads</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->campaigns as $campaign)
                            <tr>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="text-decoration-none">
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
                                <td>${{ number_format($campaign->budget, 2) }}</td>
                                <td><span class="badge bg-primary">{{ $campaign->leads->count() }}</span></td>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2">No campaigns created yet</p>
                </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Assigned Leads ({{ $user->assignedLeads->count() }})</h5>
            </div>
            <div class="card-body">
                @if($user->assignedLeads->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Lead Name</th>
                                <th>Email</th>
                                <th>Campaign</th>
                                <th>Status</th>
                                <th>Score</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->assignedLeads->take(10) as $lead)
                            <tr>
                                <td>{{ $lead->name }}</td>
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
                                <td>
                                    <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($user->assignedLeads->count() > 10)
                <div class="text-center mt-2">
                    <a href="{{ route('leads.index') }}?assigned_to={{ $user->id }}" class="btn btn-sm btn-outline-primary">
                        View All Leads
                    </a>
                </div>
                @endif
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2">No leads assigned yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

