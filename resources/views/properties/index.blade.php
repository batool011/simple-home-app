@extends('layouts.app')

@section('page-title', 'العقارات')
@section('page-icon', 'bi-building')

@section('content')
    <!-- Add Button -->
    <div class="mb-4">
        <a href="/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة عقار جديد
        </a>
    </div>

    <!-- Properties Grid -->
    <div class="row">
        @forelse($properties as $property)
            <div class="col-md-6 col-lg-4">
                <div class="property-card">
                    <div class="property-image">
                        <i class="bi bi-house-fill"></i>
                    </div>
                    <div class="property-body">
                        <h5 class="property-title">{{ $property->title }}</h5>
                        <p class="property-price">
                            <i class="bi bi-tag"></i> {{ number_format($property->price) }} ريال
                        </p>
                        <div class="property-info">
                            <span><i class="bi bi-geo-alt"></i> {{ $property->location }}</span>
                            <span>
                                @if($property->status === 'available')
                                    <span class="badge-success">متاح</span>
                                @else
                                    <span class="badge-warning">مباع</span>
                                @endif
                            </span>
                        </div>
                        <p style="color: #718096; font-size: 13px; line-height: 1.5;">
                            {{ \Illuminate\Support\Str::limit($property->description, 80) }}
                        </p>
                        <div class="property-actions">
                            <a href="/properties/{{ $property->id }}" class="btn btn-primary" style="flex: 1;">
                                <i class="bi bi-eye"></i> عرض
                            </a>
                            <a href="/properties/{{ $property->id }}/edit" class="btn btn-warning" style="flex: 1;">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                            <form method="POST" action="/properties/{{ $property->id }}" style="flex: 1;" onsubmit="return confirm('هل تريد حذف هذا العقار؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info" style="border-radius: 12px; padding: 30px; text-align: center;">
                    <i class="bi bi-info-circle" style="font-size: 32px;"></i>
                    <p class="mt-3 mb-0">لا توجد عقارات حالياً</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection