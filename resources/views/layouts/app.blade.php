<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SpendWise Laravel expense tracker">
    <title>@yield('title', 'SpendWise')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="{{ route('dashboard') }}">SpendWise</a>
        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('expenses.index') }}">Expenses</a>
            <a class="nav-cta" href="{{ route('expenses.create') }}">+ Add expense</a>
        </nav>
    </div>
</header>

<main class="container">
    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
