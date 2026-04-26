@extends('layouts.app')

@section('page-title', 'تفاصيل العقار')
@section('page-icon', 'bi-house-door')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="/properties" class="btn btn-secondary">
                    <i class="bi bi-arrow-right"></i> رجوع
                </a>
                <div class="d-flex gap-2">
                    <a href="/properties/{{ $property->id }}/edit" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> تعديل
                    </a>
                    <form method="POST" action="/properties/{{ $property->id }}" onsubmit="return confirm('هل تريد حذف هذا العقار؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> حذف
                        </button>
                    </form>
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <h2 style="color: #2d3748; font-weight: 800;">{{ $property->title }}</h2>
                    <p style="color: #718096; line-height: 1.8;">{{ $property->description }}</p>
                </div>
                <div class="col-lg-4">
                    <div class="card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                        <div class="card-body">
                            <h5 class="mb-3" style="color: white;">معلومات العقار</h5>
                            <p class="mb-2"><strong>السعر:</strong> {{ number_format($property->price) }} ريال</p>
                            <p class="mb-2"><strong>الموقع:</strong> {{ $property->location }}</p>
                            <p class="mb-2"><strong>الحالة:</strong> {{ $property->status === 'sold' ? 'مباع' : 'متاح' }}</p>
                            <p class="mb-2"><strong>غرف النوم:</strong> {{ $property->bedrooms }}</p>
                            <p class="mb-2"><strong>الحمامات:</strong> {{ $property->bathrooms }}</p>
                            <p class="mb-0"><strong>المساحة:</strong> {{ $property->area }} م²</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection