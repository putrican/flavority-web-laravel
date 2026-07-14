@extends('layouts.admin') 
@section('content')
<div class="card shadow-sm border-0">
    
    <div class="card-">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
            <h4 class="card-title">Data Product</h4>
              <a href="{{ route('data-product.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 rounded-2 shadow-sm fw-semibold">
            <i class="ti ti-plus fs-5"></i>
            NEW PRODUCT
        </a>
        </div>
    </div>
    <div class="card-cody">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Variants</th>
                    <th>Status</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                @forelse ( $products as $index => $product )
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $product ->product_name }}</td>
                        <td>{{ $product ->category->category_name }}</td>
                        <td>{{ $product ->variants->count() }}</td>
                        <td>
                            <span class="badge rounded-all {{ $product->is_active ? 'text-bg-primary' : 'text-bg-warning'}}">{{ $product->is_active ? 'Active' : 'Not Active'}}</span>
                        </td>
                        <td>
                            <div>
                            <a href="{{ route('data-product.edit', $product->id) }}" class="btn btn-info btn-sm">Edit</a>
                            <a href="{{ route('data-product.destroy', $product->id) }}" data-confirm-delete = "true" class="btn btn-danger btn-sm">Hapus</a>
                            </div>
                            
                        </td>
                        
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No Data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@endsection