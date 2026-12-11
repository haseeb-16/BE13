<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function __construct(private readonly DepartmentService $departments) {}

    public function index(): View
    {
        return view('departments.index', ['departments' => $this->departments->paginate()]);
    }

    public function create(): View
    {
        return view('departments.create');
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = $this->departments->create($request->validated());
        return redirect()->route('departments.show', $department)->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        $department->load('employees');
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $this->departments->update($department, $request->validated());
        return redirect()->route('departments.show', $department)->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if (! $this->departments->delete($department)) {
            return redirect()->route('departments.index')->with('error', 'Cannot delete a department while employees are assigned to it.');
        }
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
