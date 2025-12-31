@extends('layouts.app')

@section('page-title', 'View Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Products
    </a>
    <div>
        <h2 class="d-inline-block me-3">{{ $product->name }}</h2>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" 
              onsubmit="return confirm('Are you sure you want to delete this product?');">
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
                <h5 class="mb-0">Product Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">Name:</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>SKU:</th>
                            <td><code>{{ $product->sku }}</code></td>
                        </tr>
                        <tr>
                            <th>Category:</th>
                            <td>{{ $product->category ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Price:</th>
                            <td><strong>${{ number_format($product->price, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Stock Quantity:</th>
                            <td>
                                <span class="badge {{ $product->stock_quantity > 100 ? 'bg-success' : ($product->stock_quantity > 0 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>{{ $product->description ?? 'No description provided' }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($product->campaigns->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Associated Campaigns</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Campaign Name</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->campaigns as $campaign)
                            <tr>
                                <td>{{ $campaign->name }}</td>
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
                                <td>{{ $campaign->start_date->format('M d, Y') }}</td>
                                <td>{{ $campaign->end_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

