@extends('layouts.app')

@section('page-title', 'تعديل العقار')
@section('page-icon', 'bi-pencil-square')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="/properties/{{ $property->id }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="title" class="form-control" value="{{ $property->title }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">السعر</label>
                        <input type="number" name="price" class="form-control" value="{{ $property->price }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="4">{{ $property->description }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الموقع</label>
                        <input type="text" name="location" class="form-control" value="{{ $property->location }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ $property->status === 'available' ? 'selected' : '' }}>متاح</option>
                            <option value="sold" {{ $property->status === 'sold' ? 'selected' : '' }}>مباع</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">غرف النوم</label>
                        <input type="number" name="bedrooms" class="form-control" value="{{ $property->bedrooms }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحمامات</label>
                        <input type="number" name="bathrooms" class="form-control" value="{{ $property->bathrooms }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">المساحة (م²)</label>
                        <input type="number" name="area" class="form-control" value="{{ $property->area }}">
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button class="btn btn-primary">
                            <i class="bi bi-save"></i> تحديث
                        </button>
                        <a href="/properties/{{ $property->id }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
