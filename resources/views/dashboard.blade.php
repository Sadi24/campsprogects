@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">لوحة التحكم</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">المشاريع الفعالة</h5>
                    <p class="card-text fs-2">{{ $activeProjects }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">المشاريع غير الفعالة</h5>
                    <p class="card-text fs-2">{{ $inactiveProjects }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">عدد المخيمات</h5>
                    <p class="card-text fs-2">{{ $campsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">عدد المستفيدين</h5>
                    <p class="card-text fs-2">{{ $beneficiariesCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <!-- تصغير حجم الـchart -->
            <div style="height:300px;">
                <canvas id="projectsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('projectsChart').getContext('2d');
    const projectsChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['المشاريع الفعالة', 'المشاريع غير الفعالة'],
            datasets: [{
                label: 'المشاريع',
                data: [{{ $projectStats['active'] }}, {{ $projectStats['inactive'] }}],
                backgroundColor: ['#28a745', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // يسمح بتغيير حجم الرسم البياني
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
