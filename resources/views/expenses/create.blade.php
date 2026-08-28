@extends('layouts.app')

@section('title', 'Add Expense — SpendWise')

@section('content')
<a class="back-link" href="{{ route('expenses.index') }}">← Back to expenses</a>

<section class="panel form-panel">
    <p class="eyebrow">Expense</p>
    <h1 class="form-title">Add expense</h1>

    <form method="post" action="{{ route('expenses.store') }}" class="stack-form">
        @csrf

        @include('expenses.partials.form')

        <button class="primary-btn" type="submit">Save expense</button>
    </form>
</section>
@endsection
