<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->with('department.company')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            })
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where('department_id', $request->input('department_id'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::with('company')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users', 'departments'));
    }

    public function create()
    {
        Gate::authorize('create', User::class);

        $departments = Department::with('company')
            ->orderBy('name')
            ->get();

        return view('users.create', compact('departments'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['admin', 'manager', 'employee'])],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'تمت إضافة المستخدم بنجاح');
    }

    public function show(User $user)
    {
        Gate::authorize('view', $user);

        $user->load('department.company');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        $departments = Department::with('company')
            ->orderBy('name')
            ->get();

        return view('users.edit', compact('user', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['admin', 'manager', 'employee'])],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Prevent an admin from disabling or demoting their own account.
        if ($user->id === auth()->id()) {
            if ($data['role'] !== 'admin' || !$data['is_active']) {
                return back()
                    ->withErrors([
                        'role' => 'لا يمكنك إزالة صلاحيات الأدمن أو تعطيل حسابك.',
                    ])
                    ->withInput();
            }
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تعديل المستخدم بنجاح');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        if (
            $user->assignedTasks()->exists() ||
            $user->createdTasks()->exists() ||
            $user->tasks()->exists() ||
            $user->comments()->exists() ||
            $user->attachments()->exists()
        ) {
            return redirect()
                ->route('users.index')
                ->with('error', 'لا يمكن حذف المستخدم لوجود بيانات مرتبطة به. يمكنك تعطيل حسابه بدلًا من ذلك.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    public function resetPassword(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()
            ->route('users.edit', $user)
            ->with('success', 'تم تحديث كلمة المرور بنجاح');
    }
}
