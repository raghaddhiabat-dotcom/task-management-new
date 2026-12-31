<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Department::class);

        $departments = Department::query()
            ->with('company')
            ->withCount(['users', 'tasks'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'name',
                    'like',
                    '%' . $request->input('search') . '%'
                );
            })
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->input('company_id'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::orderBy('name')->get();

        return view('departments.index', compact('departments', 'companies'));
    }

    public function create()
    {
        Gate::authorize('create', Department::class);

        $companies = Company::orderBy('name')->get();

        return view('departments.create', compact('companies'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Gate::authorize('create', Department::class);

        Department::create($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'تمت إضافة القسم بنجاح');
    }

    public function show(Department $department)
    {
        Gate::authorize('view', $department);

        $department->load('company');
        $department->loadCount(['users', 'tasks']);

        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        Gate::authorize('update', $department);

        $companies = Company::orderBy('name')->get();

        return view('departments.edit', compact('department', 'companies'));
    }

    public function update(
        UpdateDepartmentRequest $request,
        Department $department
    ) {
        Gate::authorize('update', $department);

        $department->update($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'تم تعديل القسم بنجاح');
    }

    public function destroy(Department $department)
    {
        Gate::authorize('delete', $department);

        $usersCount = $department->users()->count();
        $tasksCount = $department->tasks()->count();

        if ($usersCount > 0 || $tasksCount > 0) {
            return redirect()
                ->route('departments.index')
                ->with(
                    'error',
                    "لا يمكن حذف القسم لوجود {$usersCount} مستخدم و{$tasksCount} مهمة مرتبطة به."
                );
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'تم حذف القسم بنجاح');
    }
}
