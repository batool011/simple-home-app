@extends('layouts.app')

@section('page-title', 'الشكاوى')
@section('page-icon', 'bi-exclamation-triangle')

@section('content')
    @if($complaints->isEmpty())
        <div class="alert alert-info" style="border-radius: 12px; padding: 30px; text-align: center;">
            <i class="bi bi-info-circle" style="font-size: 32px;"></i>
            <p class="mt-3 mb-0">لا توجد شكاوى حالياً</p>
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="bi bi-hash"></i> الرقم</th>
                                <th><i class="bi bi-file-text"></i> العنوان</th>
                                <th><i class="bi bi-chat-dots"></i> الرسالة</th>
                                <th><i class="bi bi-info-circle"></i> الحالة</th>
                                <th><i class="bi bi-calendar"></i> التاريخ</th>
                                <th><i class="bi bi-tools"></i> الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $complaint)
                                <tr>
                                    <td>#{{ $complaint->id }}</td>
                                    <td>
                                        <span style="font-weight: 600; color: #2d3748;">{{ $complaint->title }}</span>
                                    </td>
                                    <td>
                                        <span style="color: #718096;">{{ \Illuminate\Support\Str::limit($complaint->message, 40) }}</span>
                                    </td>
                                    <td>
                                        @if($complaint->status === 'pending')
                                            <span class="badge-warning">قيد الانتظار</span>
                                        @else
                                            <span class="badge-success">محلولة</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 13px; color: #718096;">
                                        {{ $complaint->created_at->format('Y-m-d H:i') }}
                                    </td>
                                    <td>
                                        <form method="POST" action="/complaints/{{ $complaint->id }}/status" class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending" {{ $complaint->status !== 'resolved' ? 'selected' : '' }}>قيد الانتظار</option>
                                                <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>محلولة</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600;">
                                                <i class="bi bi-check"></i> حفظ
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
