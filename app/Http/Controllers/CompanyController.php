<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Company::class);

        $companies = Company::query()
            ->withCount('departments')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'name',
                    'like',
                    '%' . $request->input('search') . '%'
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        Gate::authorize('create', Company::class);

        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request)
    {
        Gate::authorize('create', Company::class);

        Company::create($request->validated());

        return redirect()
            ->route('companies.index')
            ->with('success', 'تمت إضافة الشركة بنجاح');
    }

    public function show(Company $company)
    {
        Gate::authorize('view', $company);

        $company->loadCount('departments');

        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        Gate::authorize('update', $company);

        return view('companies.edit', compact('company'));
    }

    public function update(
        UpdateCompanyRequest $request,
        Company $company
    ) {
        Gate::authorize('update', $company);

        $company->update($request->validated());

        return redirect()
            ->route('companies.index')
            ->with('success', 'تم تعديل الشركة بنجاح');
    }

    public function destroy(Company $company)
    {
        Gate::authorize('delete', $company);

        $departmentsCount = $company->departments()->count();

        // منع حذف شركة مرتبطة بأقسام لحماية البيانات
        if ($departmentsCount > 0) {
            return redirect()
                ->route('companies.index')
                ->with(
                    'error',
                    "لا يمكن حذف الشركة لأنها تحتوي على {$departmentsCount} قسم."
                );
        }

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'تم حذف الشركة بنجاح');
    }
}
