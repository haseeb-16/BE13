@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="mb-3">Add Employee</h1>
    @include('partials.flash-messages')
    <form method="POST" action="{{ route('employees.store') }}" class="card card-body bg-white">
        @csrf
        @include('employees._form')
        <div><button class="btn btn-primary">Save Employee</button> <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a></div>
    </form>
</div>
@endsection
