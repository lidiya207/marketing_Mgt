@extends('layouts.app')

@section('page-title', 'Lead Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Leads
    </a>
    <div>
        <h2 class="d-inline-block me-3">{{ $lead->name }}</h2>
        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline" 
              onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i>Delete
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lead Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">Name:</th>
                            <td>{{ $lead->name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>{{ $lead->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Company:</th>
                            <td>{{ $lead->company ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Campaign:</th>
                            <td>
                                <a href="{{ route('campaigns.show', $lead->campaign) }}">
                                    {{ $lead->campaign->name }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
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
                        </tr>
                        <tr>
                            <th>Score:</th>
                            <td>
                                <span class="badge 
                                    @if($lead->score >= 70) bg-success
                                    @elseif($lead->score >= 40) bg-warning
                                    @else bg-secondary
                                    @endif">
                                    {{ $lead->score }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Source:</th>
                            <td>{{ $lead->source ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Assigned To:</th>
                            <td>{{ $lead->assignedUser ? $lead->assignedUser->name : 'Unassigned' }}</td>
                        </tr>
                        <tr>
                            <th>Contacted At:</th>
                            <td>{{ $lead->contacted_at ? $lead->contacted_at->format('M d, Y H:i') : 'Not contacted yet' }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $lead->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $lead->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($lead->notes)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Notes</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $lead->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

