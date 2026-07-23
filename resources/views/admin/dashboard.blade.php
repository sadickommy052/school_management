@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview & Statistics')

@section('content')
<div class="fade-in">
    <!-- ====== STATISTICS CARDS ====== -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Students -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Students</div>
                        <div class="stat-number">{{ $totalStudents ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change up">
                                <i class="fas fa-arrow-up"></i> 12%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Teachers -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Teachers</div>
                        <div class="stat-number">{{ $totalTeachers ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change up">
                                <i class="fas fa-arrow-up"></i> 5%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Classes -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Classes</div>
                        <div class="stat-number">{{ $totalClasses ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change up">
                                <i class="fas fa-arrow-up"></i> 8%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-school text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Subjects -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #17a2b8;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Subjects</div>
                        <div class="stat-number">{{ $totalSubjects ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change down">
                                <i class="fas fa-arrow-down"></i> 2%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-book text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== SECOND ROW ====== -->
    <div class="row g-4 mb-4">
        <!-- Card 5: Total Marks -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #6f42c1;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Marks</div>
                        <div class="stat-number">{{ $totalMarks ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change up">
                                <i class="fas fa-arrow-up"></i> 15%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-edit text-purple"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 6: Results -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="stat-card" style="border-left-color: #fd7e14;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Results Generated</div>
                        <div class="stat-number">{{ $totalResults ?? 0 }}</div>
                        <div class="mt-1">
                            <span class="stat-change up">
                                <i class="fas fa-arrow-up"></i> 10%
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.75rem;">vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-file-alt text-orange"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== CHARTS & TABLES ====== -->
    <div class="row g-4">
        <!-- Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-chart-bar me-2 text-primary"></i>Monthly Performance</span>
                    <div>
                        <select class="form-select form-select-sm" style="width: auto; display: inline-block;">
                            <option>This Year</option>
                            <option>Last Year</option>
                            <option>This Month</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-xl-4 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-clock me-2 text-warning"></i>Recent Activity
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-plus text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="d-block">New student registered</small>
                                <small class="text-muted">2 minutes ago</small>
                            </div>
                            <span class="badge bg-success">New</span>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-edit text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="d-block">Marks updated for Class 10</small>
                                <small class="text-muted">15 minutes ago</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-file-pdf text-danger"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="d-block">New report generated</small>
                                <small class="text-muted">1 hour ago</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-calendar text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="d-block">Exam schedule updated</small>
                                <small class="text-muted">3 hours ago</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user text-info"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="d-block">New teacher assigned</small>
                                <small class="text-muted">5 hours ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ====== PERFORMANCE CHART ======
        const ctx = document.getElementById('performanceChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Students',
                        data: [65, 78, 82, 90, 95, 110, 115, 130, 145, 150, 168, 180],
                        borderColor: '#4e8df5',
                        backgroundColor: 'rgba(78, 141, 245, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Results',
                        data: [45, 55, 60, 70, 75, 85, 90, 95, 105, 115, 125, 140],
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush