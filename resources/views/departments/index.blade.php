@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h1>Departments</h1><a href="{{ route('departments.create') }}" class="btn btn-primary">Add Department</a></div>
    @include('partials.flash-messages')
    <div class="table-responsive"><table class="table table-bordered table-striped bg-white">
        <thead><tr><th>Name</th><th>Description</th><th>Employees</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($departments as $department)
            <tr><td>{{ $department->name }}</td><td>{{ $department->description ?: '—' }}</td><td>{{ $department->employees_count }}</td>
                <td class="text-nowrap"><a class="btn btn-sm btn-info" href="{{ route('departments.show', $department) }}">View</a> <a class="btn btn-sm btn-warning" href="{{ route('departments.edit', $department) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('Delete this department?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center py-4">No departments yet. Add a department first.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $departments->links() }}
</div>
@endsection
