@extends('layouts.admin') 
@section('content')
<div class="container-fluid px-0" style="max-width: 800px; margin: 0 auto;"> <!-- Membatasi lebar form agar lebih rapi -->
    <div class="card shadow-sm border-0">
        <!-- Header Card -->
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3 border-bottom">
            <h4 class="card-title mb-0 fw-bold text-primary">Form Edit Category</h4>
            <a href="{{ route('data-category.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 rounded-2">
                <i class="ti ti-arrow-left"></i> Back
            </a>
        </div>
        
        <!-- Body Card (Sekarang berada di dalam elemen .card yang benar) -->
        <div class="card-body p-4">
            <!-- Komponen Form Anda -->
            <x-category.form-category :category="$category"/>
        </div>
    </div>
</div>
@endsection