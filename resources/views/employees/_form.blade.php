<div class="mb-3">
    <label class="form-label" for="department_id">Department</label>
    <select class="form-select" id="department_id" name="department_id" required>
        <option value="">Choose department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id ?? '') == $department->id)>{{ $department->name }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label" for="first_name">First name</label><input class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name ?? '') }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label" for="last_name">Last name</label><input class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name ?? '') }}" required></div>
</div>
<div class="mb-3"><label class="form-label" for="email">Email</label><input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required></div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $employee->phone ?? '') }}"></div>
    <div class="col-md-6 mb-3"><label class="form-label" for="job_title">Job title</label><input class="form-control" id="job_title" name="job_title" value="{{ old('job_title', $employee->job_title ?? '') }}" required></div>
</div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label" for="salary">Salary</label><input type="number" min="0" step="0.01" class="form-control" id="salary" name="salary" value="{{ old('salary', $employee->salary ?? '') }}"></div>
    <div class="col-md-6 mb-3"><label class="form-label" for="hire_date">Hire date</label><input type="date" class="form-control" id="hire_date" name="hire_date" value="{{ old('hire_date', isset($employee) && $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}"></div>
</div>
