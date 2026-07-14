@extends('layouts.admin') 
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
        <h4 class="card-title mb-0 fw-bold text-primary">Data Categories</h4>
        <a href="{{ route('data-category.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 rounded-2 shadow-sm fw-semibold">
            <i class="ti ti-plus fs-5"></i>
            NEW CATEGORY
        </a>
    </div>
    
    <div class="card-body p-4">
        <div class="row g-4">
        @forelse ($categories as $index => $category)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm custom-card overflow-hidden text-center">
                    
                    <div class="position-relative bg-light text-center" style="height: 200px;">
                        <img src="{{ $category->image }}" alt="{{ $category->category_name }}" class="w-100 h-100" style="object-fit: cover;">
                    </div>
                    
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <h5 class="card-title fw-bold text-dark mb-3">{{ $category->category_name }}</h5>
                        
                        <div class="d-flex justify-content-center gap-2 mt-auto">
                            <a href="{{ route('data-category.edit',$category->slug) }}" class="btn btn-outline-primary btn-sm px-3 rounded-2" title="Edit">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('data-category.show',$category->slug) }}" class="btn btn-info btn-sm text-white px-3 rounded-2" title="Detail">
                                <i class="ti ti-basket"></i> Detail
                            </a>
                            <a href="{{ route('data-category.destroy',$category->slug) }}" data-confirm-delete="true" class="btn btn-danger btn-sm px-3 rounded-2" title="Delete">
                                <i class="ti ti-trash"></i> Delete
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="Empty" style="width: 80px; opacity: 0.5;" class="mb-3">
                <p class="text-muted mb-0 fw-medium">Belum ada data kategori yang tersedia.</p>
            </div>
        @endforelse
        </div>
    </div>
</div>

<style>
    .custom-card {
        transition: all 0.3s ease-in-out;
        border-radius: 12px;
    }
    /* Efek ketika kursor diarahkan ke card (Shade & sedikit naik) */
    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
    }
    /* Memastikan gambar juga ikut melengkung sesuai card-nya */
    .custom-card img {
        transition: transform 0.3s ease;
    }
    .custom-card:hover img {
        transform: scale(1.03);
    }
</style>
@endsection