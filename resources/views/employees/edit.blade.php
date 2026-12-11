@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="mb-3">Edit Employee</h1>
    @include('partials.flash-messages')
    <form method="POST" action="{{ route('employees.update', $employee) }}" class="card card-body bg-white">
        @csrf @method('PUT')
        @include('employees._form')
        <div><button class="btn btn-primary">Update Employee</button> <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">Cancel</a></div>
    </form>
</div>
@endsection
