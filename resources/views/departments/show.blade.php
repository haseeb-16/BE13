@extends('layouts.app')
@section('content')
<div class="container py-4">
    @include('partials.flash-messages')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1>{{ $department->name }}</h1><div><a class="btn btn-warning" href="{{ route('departments.edit', $department) }}">Edit</a> <a class="btn btn-secondary" href="{{ route('departments.index') }}">Back</a></div></div>
    <div class="card mb-4"><div class="card-body"><p><strong>Description:</strong> {{ $department->description ?: 'No description provided.' }}</p><p><strong>Employee count:</strong> {{ $department->employees->count() }}</p></div></div>
    <h2 class="h4">Employees in this department</h2>
    <ul class="list-group">
        @forelse ($department->employees as $employee)
            <li class="list-group-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a> — {{ $employee->job_title }}</li>
        @empty
            <li class="list-group-item">No employees assigned.</li>
        @endforelse
    </ul>
</div>
@endsection
