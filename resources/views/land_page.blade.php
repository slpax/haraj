@extends('layouts.app')

@section('main_content')
    <h2 class="text-center mb-4">أهلاً بك في معرضنا، اختر الماركة:</h2>
    <div class="row justify-content-center gap-2">
        @foreach($brands as $b)
            <a href="/car/{{ $b }}" class="btn btn-outline-primary col-md-2">{{ $b }}</a>
        @endforeach
        <a href="/car" class="btn btn-dark col-md-2">كل السيارات</a>
    </div>

    <div class="p-5 mb-4 bg-dark text-white rounded-5 shadow-lg text-center">
    <h1 class="display-4 fw-bold">قيادة أحلامك تبدأ من هنا</h1>
    <p class="lead">أكبر تشكيلة سيارات في المملكة بأفضل الأسعار والضمانات</p>
    <hr class="my-4 border-secondary">
    <button class="btn btn-warning btn-lg px-5 fw-bold">استكشف العروض</button>
</div>
@endsection