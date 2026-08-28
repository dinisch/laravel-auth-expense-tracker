@extends('layouts.app')

@section('title', 'Edit Expense — SpendWise')

@section('content')
<a class="back-link" href="{{ route('expenses.index') }}">← Back to expenses</a>

<section class="panel form-panel">
    <p class="eyebrow">Expense</p>
    <h1 class="form-title">Edit expense</h1>

    <form method="post" action="{{ route('expenses.update', $expense) }}" class="stack-form">
        @csrf
        @method('PUT')

        @include('expenses.partials.form', ['expense' => $expense])

        <button class="primary-btn" type="submit">Save changes</button>
    </form>
</section>
@endsection
