@extends('layouts.app')

@section('main_content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold">معرض سيارات {{ $brand ?? 'الكل' }}</h2>
        <a href="/" class="btn btn-outline-dark">الرجوع للماركات</a>
    </div>

    <div class="row">
        @foreach($Car as $item)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ $item['image'] }}" class="card-img-top" alt="صورة السيارة">                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0">{{ $item['name'] }}</h5>
                        <span class="badge bg-secondary">ID: {{ $item['id'] }}</span>
                    </div>
                    
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1"></i> المواصفات: {{ $item['specs'] }}
                    </p>

                    <div class="bg-light p-3 rounded">
                        <div class="d-flex justify-content-between mb-1">
                            <span>السعر الأساسي:</span>
                            <span>{{ number_format($item['price']) }} ريال</span>
                        </div>
                        <div class="d-flex justify-content-between text-danger small">
                            <span>ضريبة القيمة المضافة (15%):</span>
                            <span>{{ number_format($item['price'] * 0.15) }} ريال</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold text-primary">
                            <span>الإجمالي الشامل:</span>
                            <span>{{ number_format($item['price'] * 1.15) }} ريال</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-0 pb-3">
                    <button class="btn btn-primary w-100">احجز سيارتك الآن</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection