@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="mb-3">Edit Department</h1>
    @include('partials.flash-messages')
    <form method="POST" action="{{ route('departments.update', $department) }}" class="card card-body bg-white">@csrf @method('PUT') @include('departments._form')
        <div><button class="btn btn-primary">Update Department</button> <a href="{{ route('departments.show', $department) }}" class="btn btn-secondary">Cancel</a></div>
    </form>
</div>
@endsection
