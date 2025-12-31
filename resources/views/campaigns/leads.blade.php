@extends('layouts.app')

@section('page-title', 'Campaign Leads')

@section('content')
<div class="page-header">
    <h1 class="page-title">Leads for: {{ $campaign->name }}</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}">Campaigns</a></li>
            <li class="breadcrumb-item"><a href="{{ route('campaigns.show', $campaign) }}">{{ $campaign->name }}</a></li>
            <li class="breadcrumb-item active">Leads</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-header">
        <a href="{{ route('leads.create') }}?campaign_id={{ $campaign->id }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Add Lead
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Assigned To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td><strong>{{ $lead->name }}</strong></td>
                        <td>{{ $lead->email }}</td>
                        <td>{{ $lead->phone ?? 'N/A' }}</td>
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
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No leads found</td>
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

