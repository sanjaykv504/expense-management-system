@extends('layouts.app')

@section('title', 'Dashboard')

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
            <li class="sidebar-item active">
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
            <li class="sidebar-item">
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
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-panel">
        <div class="header-container">
            <div>
                <h1 class="page-title">Welcome back, {{ Auth::user()->name }}</h1>
                <p class="page-subtitle">Track, analyze, and optimize your personal cash flow.</p>
            </div>
        </div>

        <!-- Success/Error Feedback Alerts -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Quick Stats Cards -->
        <div class="stats-grid">
            <div class="glass-card stats-card green">
                <div class="stats-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <div class="stats-title">Spent This Month</div>
                <div class="stats-value">${{ number_format($totalThisMonth, 2) }}</div>
            </div>
            
            <div class="glass-card stats-card">
                <div class="stats-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <div class="stats-title">Daily Average (Current Month)</div>
                <div class="stats-value">${{ number_format($avgDailyThisMonth, 2) }}</div>
            </div>

            <div class="glass-card stats-card">
                <div class="stats-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <div class="stats-title">Total All-Time Spent</div>
                <div class="stats-value">${{ number_format($totalAllTime, 2) }}</div>
            </div>
        </div>

        <!-- Dashboard Layout Split -->
        <div class="dashboard-grid-split">
            <!-- Expenses List Card (Left Side) -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Filter Bar -->
                <div class="glass-card filters-panel">
                    <form action="{{ route('dashboard') }}" method="GET" class="filters-form">
                        <div class="filter-group">
                            <label for="filter_category" class="form-label">Category</label>
                            <select id="filter_category" name="category" class="form-input">
                                <option value="">All Categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->value }}" {{ $category === $cat->value ? 'selected' : '' }}>
                                        {{ $cat->value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="filter_month" class="form-label">Month</label>
                            <input type="month" id="filter_month" name="month" class="form-input" value="{{ $month }}">
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn btn-secondary">
                                Apply
                            </button>
                            @if ($category || $month)
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="background: rgba(244, 63, 94, 0.05); color: var(--danger); border-color: rgba(244, 63, 94, 0.15);">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Expenses Table -->
                <div class="glass-card table-card">
                    <div class="table-header-container">
                        <h2 style="font-size: 18px; font-weight: 600;">Expenses Register</h2>
                        <span style="font-size: 13px; color: var(--text-muted);">Showing {{ $expenses->count() }} items</span>
                    </div>

                    <div class="table-container">
                        @if ($expenses->isEmpty())
                            <div class="empty-state">
                                <div class="empty-state-icon">💸</div>
                                <p>No expenses found matching the criteria.</p>
                            </div>
                        @else
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th style="text-align: right;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expenses as $expense)
                                        <tr>
                                            <td style="font-weight: 500; white-space: nowrap;">
                                                {{ $expense->date->format('M d, Y H:i') }}
                                            </td>
                                            <td>
                                                <span class="category-tag tag-{{ $expense->category->value }}">
                                                    {{ $expense->category->value }}
                                                </span>
                                            </td>
                                            <td style="font-weight: 700; color: var(--text-primary);">
                                                ${{ number_format($expense->amount, 2) }}
                                            </td>
                                            <td style="color: var(--text-secondary); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ $expense->description ?? '-' }}
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="table-actions" style="justify-content: flex-end;">
                                                    <a href="{{ route('expenses.edit', $expense->id) }}" class="action-btn edit" title="Edit">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                            <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                        </svg>
                                                    </a>
                                                    
                                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="delete-expense-form" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn delete" title="Delete">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Log Expense Form (Right Side) -->
            <div class="glass-card form-card">
                <h3 class="form-card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Log New Expense
                </h3>

                @if ($errors->any() && !$errors->has('email') && !session('error'))
                    <div class="validation-errors" style="margin-bottom: 20px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="amount" class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" id="amount" name="amount" class="form-input" placeholder="0.00" value="{{ old('amount') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-input" required>
                            <option value="" disabled selected>Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->value }}" {{ old('category') === $cat->value ? 'selected' : '' }}>
                                    {{ $cat->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date" class="form-label">Date & Time</label>
                        <input type="datetime-local" id="date" name="date" class="form-input" value="{{ old('date', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea id="description" name="description" class="form-input" rows="3" placeholder="e.g. Lunch with team..." style="resize: vertical;">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                        Save Expense
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
