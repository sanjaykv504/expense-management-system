@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="dashboard-container">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
            Expense Management System
        </div>
        
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('dashboard') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="sidebar-item active">
                <a href="{{ route('reports.index') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                    Reports
                </a>
            </li>
        </ul>
        
        <div class="sidebar-user">
            <div class="user-info" style="margin-bottom: 16px;">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <span class="user-email">{{ Auth::user()->email }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                @csrf
                <button type="submit" class="btn btn-danger" style="width: 100%; padding: 8px 16px; font-size: 14px;">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-panel">
        <div class="header-container">
            <div>
                <h1 class="page-title">Financial Analytics & Reports</h1>
                <p class="page-subtitle">Examine spending trends, averages, and user distributions.</p>
            </div>
        </div>

        @if ($error)
            <div class="alert alert-danger">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $error }}
            </div>
        @endif

        <!-- Consolidated Filters Bar -->
        <div class="glass-card filters-panel" style="margin-bottom: 40px;">
            <form action="{{ route('reports.index') }}" method="GET" class="filters-form">
                <div class="filter-group">
                    <label for="month" class="form-label">Target Month (For Monthly & Daily reports)</label>
                    <input type="month" id="month" name="month" class="form-input" value="{{ $selectedMonth }}">
                </div>

                <button type="submit" class="btn btn-primary" style="min-width: 150px;">
                    Generate Reports
                </button>
            </form>
        </div>

        <!-- Upper Row: Monthly Category & Daily Average Reports -->
        <div class="reports-layout">
            <!-- 1. Category Monthly Report -->
            <div class="glass-card report-card">
                <div class="report-card-title">
                    <span>Monthly Categories</span>
                    <span class="report-total-amount">
                        ${{ number_format($monthlyCategoryReport['total_amount'] ?? 0.0, 2) }}
                    </span>
                </div>
                
                <p style="font-size: 14px; color: var(--text-secondary); margin-top: -12px; margin-bottom: 24px;">
                    Totals per category for <strong>{{ $monthlyCategoryReport['month_label'] ?? '' }}</strong>
                </p>

                <div class="progress-list">
                    @php
                        $monthlyTotal = $monthlyCategoryReport['total_amount'] ?? 0.0;
                    @endphp

                    @if ($monthlyTotal === 0.0)
                        <div class="empty-state" style="padding: 24px;">
                            <p style="font-size: 14px;">No expenditures logged in this month.</p>
                        </div>
                    @else
                        @foreach ($monthlyCategoryReport['categories'] ?? [] as $categoryName => $sum)
                            @php
                                $percent = $monthlyTotal > 0 ? ($sum / $monthlyTotal) * 100 : 0;
                            @endphp
                            <div class="progress-item">
                                <div class="progress-labels">
                                    <span class="progress-label-name">{{ $categoryName }}</span>
                                    <span class="progress-label-value">${{ number_format($sum, 2) }} ({{ round($percent, 1) }}%)</span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar" style="width: {{ $percent }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- 2. Average Daily Monthly Report -->
            <div class="glass-card report-card" style="display: flex; flex-direction: column;">
                <div class="report-card-title">
                    <span>Daily Averages</span>
                    <span style="color: var(--primary); font-size: 20px; font-weight: 700;">
                        ${{ number_format($averageDailyReport['average_daily_expense'] ?? 0.0, 2) }}/day
                    </span>
                </div>
                
                <p style="font-size: 14px; color: var(--text-secondary); margin-top: -12px; margin-bottom: 24px;">
                    Daily aggregate analysis for <strong>{{ $averageDailyReport['month_label'] ?? '' }}</strong>
                </p>

                <div class="stats-grid" style="grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div class="glass-card" style="padding: 16px; text-align: center; background: rgba(255, 255, 255, 0.02);">
                        <div class="stats-title" style="font-size: 12px;">Total Spent</div>
                        <div class="stats-value" style="font-size: 18px;">${{ number_format($averageDailyReport['total_spent'] ?? 0.0, 2) }}</div>
                    </div>
                    <div class="glass-card" style="padding: 16px; text-align: center; background: rgba(255, 255, 255, 0.02);">
                        <div class="stats-title" style="font-size: 12px;">Days in Month</div>
                        <div class="stats-value" style="font-size: 18px;">{{ $averageDailyReport['days_in_month'] ?? 0 }} days</div>
                    </div>
                </div>

                <!-- Daily Breakdown Chart -->
                <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: flex-end;">
                    <h4 style="font-size: 13px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); margin-bottom: 12px;">
                        Day-by-Day Activity Chart
                    </h4>
                    
                    @php
                        $maxDaily = max($averageDailyReport['daily_breakdown'] ?? [0]) ?: 1;
                        $totalDays = $averageDailyReport['days_in_month'] ?? 0;
                    @endphp

                    @if (($averageDailyReport['total_spent'] ?? 0.0) === 0.0)
                        <div class="empty-state" style="padding: 32px; border-bottom: 1px solid var(--border-color);">
                            <p style="font-size: 14px;">No activities to chart.</p>
                        </div>
                    @else
                        <div class="daily-chart">
                            @for ($day = 1; $day <= $totalDays; $day++)
                                @php
                                    $amount = $averageDailyReport['daily_breakdown'][$day] ?? 0.0;
                                    // Scale to max height of 100px
                                    $height = ($amount / $maxDaily) * 100;
                                @endphp
                                <div class="chart-bar-container" style="height: 100px;">
                                    <div class="chart-tooltip">${{ number_format($amount, 2) }} (Day {{ $day }})</div>
                                    <div class="chart-bar" style="height: {{ max($height, 3) }}%;"></div>
                                </div>
                            @endfor
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 10px; color: var(--text-muted); margin-top: 4px; padding: 0 4px;">
                            <span>Day 1</span>
                            <span>Day {{ $totalDays }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Lower Row: Category User Report (Specific User) -->
        <div class="glass-card report-card">
            <div class="report-card-title">
                <span>All-Time Expenses per Category</span>
                <span class="report-total-amount" style="color: var(--primary);">
                    Total: ${{ number_format($userCategoryReport['total_amount'] ?? 0.0, 2) }}
                </span>
            </div>
            
            <p style="font-size: 14px; color: var(--text-secondary); margin-top: -12px; margin-bottom: 24px;">
                Cumulative spending summary for user: <strong>{{ $userCategoryReport['user_name'] ?? '' }}</strong> ({{ $userCategoryReport['user_email'] ?? '' }})
            </p>

            <div class="progress-list">
                @php
                    $userTotal = $userCategoryReport['total_amount'] ?? 0.0;
                @endphp

                @if ($userTotal === 0.0)
                    <div class="empty-state" style="padding: 32px;">
                        <p style="font-size: 14px;">This user has not registered any expenses yet.</p>
                    </div>
                @else
                    @foreach ($userCategoryReport['categories'] ?? [] as $categoryName => $sum)
                        @php
                            $percent = $userTotal > 0 ? ($sum / $userTotal) * 100 : 0;
                        @endphp
                        <div class="progress-item">
                            <div class="progress-labels">
                                <span class="progress-label-name">{{ $categoryName }}</span>
                                <span class="progress-label-value">${{ number_format($sum, 2) }} ({{ round($percent, 1) }}%)</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar" style="width: {{ $percent }}%; background: linear-gradient(135deg, #10b981 0%, #059669 100%);"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
