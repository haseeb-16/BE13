@extends('layouts.app')
@section('content')
<div class="container py-4">
    @include('partials.flash-messages')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1>{{ $employee->full_name }}</h1><div><a class="btn btn-warning" href="{{ route('employees.edit', $employee) }}">Edit</a> <a class="btn btn-secondary" href="{{ route('employees.index') }}">Back</a></div></div>
    <div class="card"><div class="card-body">
        <p><strong>Email:</strong> {{ $employee->email }}</p><p><strong>Phone:</strong> {{ $employee->phone ?: 'Not provided' }}</p>
        <p><strong>Department:</strong> {{ $employee->department->name }}</p><p><strong>Job title:</strong> {{ $employee->job_title }}</p>
        <p><strong>Salary:</strong> {{ $employee->salary ? number_format((float) $employee->salary, 2) : 'Not provided' }}</p>
        <p><strong>Hire date:</strong> {{ $employee->hire_date?->format('d M Y') ?? 'Not provided' }}</p>
    </div></div>
</div>
@endsection
