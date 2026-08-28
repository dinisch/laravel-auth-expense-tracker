@extends('layouts.app')

@section('title', 'Dashboard — SpendWise')

@section('content')
<section class="page-heading">
    <div>
        <p class="eyebrow">Authenticated Dashboard</p>
        <h1>Expense overview</h1>
        <p class="muted">Track spending and understand where your money goes.</p>
    </div>
    <a class="primary-btn" href="{{ route('expenses.create') }}">+ Add expense</a>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total spending</span>
        <strong>€{{ number_format($total, 2) }}</strong>
    </article>
    <article class="stat-card">
        <span>This month</span>
        <strong>€{{ number_format($monthTotal, 2) }}</strong>
    </article>
    <article class="stat-card">
        <span>Categories</span>
        <strong>{{ $categoryTotals->count() }}</strong>
    </article>
</section>

<section class="two-panel">
    <article class="panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Breakdown</p>
                <h2>By category</h2>
            </div>
        </div>

        @forelse($categoryTotals as $item)
            <div class="category-row">
                <span>{{ $item->category }}</span>
                <strong>€{{ number_format($item->total, 2) }}</strong>
            </div>
        @empty
            <p class="muted">No expense data yet.</p>
        @endforelse
    </article>

    <article class="panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Recent</p>
                <h2>Latest expenses</h2>
            </div>
        </div>

        @forelse($recentExpenses as $expense)
            <div class="recent-row">
                <div>
                    <strong>{{ $expense->title }}</strong>
                    <span>{{ $expense->category }} · {{ $expense->spent_at->format('M j') }}</span>
                </div>
                <strong>€{{ number_format($expense->amount, 2) }}</strong>
            </div>
        @empty
            <p class="muted">No expenses yet.</p>
        @endforelse
    </article>
</section>
@endsection
