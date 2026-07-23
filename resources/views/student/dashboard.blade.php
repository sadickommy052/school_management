@extends('layouts.student')

@section('title', 'Student Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Here\'s an overview of your academic performance')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="row">
    <div class="col-12">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="mb-1">
                        <i class="fas fa-tachometer-alt me-2 text-info"></i>
                        Welcome back, {{ auth()->user()->name ?? 'Student' }}!
                    </h4>
                    <p class="text-muted mb-0">Here's an overview of your academic performance</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <span class="badge bg-info text-white p-2">
                        <i class="fas fa-calendar-alt me-1"></i>
                        {{ now()->format('l, F d, Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #3498db;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $totalSubjects ?? 0 }}</div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-book text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #2ecc71;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ number_format($averageScore ?? 0, 1) }}%</div>
                    <div class="stat-label">Average Score</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #f39c12;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $totalMarks ?? 0 }}</div>
                    <div class="stat-label">Total Marks</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-star text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card" style="border-left-color: #e74c3c;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">
                        @if($rank != 'N/A' && $rank > 0)
                            #{{ $rank }}
                        @else
                            {{ $rank }}
                        @endif
                    </div>
                    <div class="stat-label">Class Rank</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-trophy text-danger"></i>
                </div>
            </div>
            @if($division != 'N/A')
                <div class="mt-2">
                    <span class="badge division-{{ $division }}">Division {{ $division }}</span>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .page-header {
        background: white;
        padding: 20px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .page-header h4 {
        margin: 0;
        color: #2c3e50;
    }
    
    .page-header p {
        margin: 0;
    }
    
    .stat-card {
        transition: all 0.3s ease;
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border-left: 4px solid #3498db;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card .stat-icon {
        font-size: 2rem;
        opacity: 0.3;
    }
    
    .stat-card .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
    }
    
    .stat-card .stat-label {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-top: 5px;
    }
    
    .division-I {
        background: #28a745;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    
    .division-II {
        background: #17a2b8;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    
    .division-III {
        background: #ffc107;
        color: #212529;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    
    .division-IV {
        background: #fd7e14;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    
    .division-0 {
        background: #dc3545;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    
    .badge {
        padding: 5px 12px;
        font-weight: 500;
    }
    
    @media (max-width: 768px) {
        .stat-card .stat-number {
            font-size: 1.3rem;
        }
        
        .page-header {
            padding: 15px;
        }
    }
</style>
@endpush
@endsection