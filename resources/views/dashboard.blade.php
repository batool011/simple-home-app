@extends('layouts.app')

@section('page-title', 'لوحة التحكم')
@section('page-icon', 'bi-speedometer2')

@section('content')
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card stat-1">
                <div class="card-body">
                    <div class="stat-value">{{ $propertiesCount }}</div>
                    <div class="stat-label">إجمالي العقارات</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card stat-2">
                <div class="card-body">
                    <div class="stat-value">{{ $availablePropertiesCount }}</div>
                    <div class="stat-label">عقارات متاحة</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card stat-3">
                <div class="card-body">
                    <div class="stat-value">{{ $soldPropertiesCount }}</div>
                    <div class="stat-label">عقارات مباعة</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card stat-4">
                <div class="card-body">
                    <div class="stat-value">{{ $complaintsCount }}</div>
                    <div class="stat-label">إجمالي الشكاوى</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3" style="color: #2d3748; font-weight: 700;">توزيع حالة العقارات</h5>
                    <canvas id="propertiesStatusChart" height="160"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3" style="color: #2d3748; font-weight: 700;">حالة الشكاوى</h5>
                    <canvas id="complaintsStatusChart" height="160"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- More Charts -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3" style="color: #2d3748; font-weight: 700;">المستخدمين خلال الأشهر</h5>
                    <canvas id="usersMonthlyChart" height="180"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3" style="color: #2d3748; font-weight: 700;">العقارات المضافة شهرياً</h5>
                    <canvas id="propertiesMonthlyChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h5 class="mb-2" style="color: white;">الشهر الأكثر شكاوى والأقل عقارات</h5>
                            <p class="mb-0" style="font-size: 16px; font-weight: 600;">
                                {{ $mostComplaintsLeastPropertiesMonth['label'] ?? '-' }} | 
                                شكاوى: {{ $mostComplaintsLeastPropertiesMonth['complaints'] ?? 0 }} | 
                                عقارات: {{ $mostComplaintsLeastPropertiesMonth['properties'] ?? 0 }}
                            </p>
                        </div>
                        <i class="bi bi-graph-up" style="font-size: 48px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra-js')
<script>

    const monthLabels = @json($monthLabels);
    const usersMonthlyCounts = @json($usersMonthlyCounts);
    const propertiesMonthlyCounts = @json($propertiesMonthlyCounts);

    new Chart(document.getElementById('propertiesStatusChart'), {
        type: 'bar',
        data: {
            labels: ['متاحة', 'مباعة'],
            datasets: [{
                label: 'العقارات',
                data: [{{ $availablePropertiesCount }}, {{ $soldPropertiesCount }}],
                backgroundColor: ['#667eea', '#764ba2'],
                borderRadius: 8,
                maxBarThickness: 70
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('complaintsStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['قيد الانتظار', 'محلولة'],
            datasets: [{
                data: [{{ $pendingComplaintsCount }}, {{ $resolvedComplaintsCount }}],
                backgroundColor: ['#f093fb', '#667eea']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    new Chart(document.getElementById('usersMonthlyChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'المستخدمين',
                data: usersMonthlyCounts,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.15)',
                fill: true,
                tension: 0.3,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('propertiesMonthlyChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'العقارات',
                data: propertiesMonthlyCounts,
                borderColor: '#764ba2',
                backgroundColor: 'rgba(118, 75, 162, 0.15)',
                fill: true,
                tension: 0.3,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endsection
