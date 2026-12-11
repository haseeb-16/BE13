<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BE13 Employee Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">BE13 Company Portal</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('employees.index') }}">Employees</a>
            <a class="nav-link" href="{{ route('departments.index') }}">Departments</a>
        </div>
    </div>
</nav>
<main>
    @yield('content')
</main>
<footer class="text-center text-secondary py-4"><small>BE13 Laravel Employee Management System</small></footer>
</body>
</html>
