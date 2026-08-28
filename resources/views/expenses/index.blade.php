@extends('layouts.app')

@section('title', 'Expenses — SpendWise')

@section('content')
<section class="page-heading">
    <div>
        <p class="eyebrow">Expenses</p>
        <h1>Your expenses</h1>
        <p class="muted">Search, filter and manage your personal spending.</p>
    </div>
    <a class="primary-btn" href="{{ route('expenses.create') }}">+ Add expense</a>
</section>

<section class="panel">
    <form method="get" class="filters">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search expenses...">

        <select name="category">
            <option value="">All categories</option>
            @foreach(['Food', 'Transport', 'Housing', 'Shopping', 'Health', 'Education', 'Other'] as $option)
                <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
            @endforeach
        </select>

        <button class="secondary-btn" type="submit">Filter</button>
        <a class="text-link" href="{{ route('expenses.index') }}">Clear</a>
    </form>
</section>

<section class="expense-list">
    @forelse($expenses as $expense)
        <article class="expense-card">
            <div>
                <div class="expense-title-row">
                    <h2>{{ $expense->title }}</h2>
                    <span class="category-pill">{{ $expense->category }}</span>
                </div>

                @if($expense->notes)
                    <p>{{ $expense->notes }}</p>
                @endif

                <div class="meta">{{ $expense->spent_at->format('M j, Y') }}</div>
            </div>

            <div class="expense-side">
                <strong>€{{ number_format($expense->amount, 2) }}</strong>
                <div class="actions">
                    <a href="{{ route('expenses.edit', $expense) }}">Edit</a>
                    <form method="post" action="{{ route('expenses.destroy', $expense) }}"
                          onsubmit="return confirm('Delete this expense?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <section class="panel empty-state">
            <div class="empty-icon">€</div>
            <h2>No expenses found</h2>
            <p>Add your first expense or adjust the filters.</p>
        </section>
    @endforelse

    <div class="pagination-wrap">
        {{ $expenses->links() }}
    </div>
</section>
@endsection
