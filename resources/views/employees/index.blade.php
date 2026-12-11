@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h1>Employees</h1><a href="{{ route('employees.create') }}" class="btn btn-primary">Add Employee</a></div>
    @include('partials.flash-messages')
    <div class="table-responsive"><table class="table table-bordered table-striped bg-white align-middle">
        <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Job title</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($employees as $employee)
            <tr>
                <td>{{ $employee->full_name }}</td><td>{{ $employee->email }}</td><td>{{ $employee->department->name }}</td><td>{{ $employee->job_title }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-info" href="{{ route('employees.show', $employee) }}">View</a>
                    <a class="btn btn-sm btn-warning" href="{{ route('employees.edit', $employee) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete this employee?')">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4">No employees yet. Add your first employee.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $employees->links() }}
</div>
@endsection
