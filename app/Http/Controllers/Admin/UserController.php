<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintCategory;
use App\Models\PortalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = PortalUser::query()->with('categories')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', [
            'user' => new PortalUser(['role' => PortalUser::ROLE_STAFF, 'is_active' => true]),
            'categories' => ComplaintCategory::query()->orderBy('id')->get(),
            'selected' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = PortalUser::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'staff_username' => $data['staff_username'] ?: null,
            'is_active' => $request->boolean('is_active'),
            'password' => PortalUser::makePassword(),
        ]);
        $this->syncCategories($user, $data['categories'] ?? []);

        return redirect()->route('admin.users.index')->with('status', 'บันทึกสิทธิผู้ใช้งานแล้ว');
    }

    public function edit(PortalUser $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'categories' => ComplaintCategory::query()->orderBy('id')->get(),
            'selected' => $user->categories()->pluck('title.id')->all(),
        ]);
    }

    public function update(Request $request, PortalUser $user)
    {
        $data = $this->validated($request, $user);
        if ($user->isAdmin() && $data['role'] !== PortalUser::ROLE_ADMIN && $this->isLastAdmin($user)) {
            return back()->withInput()->withErrors(['role' => 'ต้องมีผู้ดูแลระบบอย่างน้อยหนึ่งคน']);
        }

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'staff_username' => $data['staff_username'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ])->save();
        $this->syncCategories($user, $data['categories'] ?? []);

        return redirect()->route('admin.users.index')->with('status', 'แก้ไขสิทธิผู้ใช้งานแล้ว');
    }

    public function destroy(PortalUser $user)
    {
        if ($user->is(Auth::guard('portal')->user()) || ($user->isAdmin() && $this->isLastAdmin($user))) {
            return back()->withErrors(['user' => 'ไม่สามารถลบบัญชีนี้ได้']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'ลบผู้ใช้งานแล้ว');
    }

    private function validated(Request $request, ?PortalUser $user = null): array
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'ends_with:@kku.ac.th', Rule::unique('portal_users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(PortalUser::roleOptions()))],
            'staff_username' => ['nullable', 'string', 'max:50'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:title,id'],
        ], [
            'name.required' => 'กรุณากรอกชื่อ',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.ends_with' => 'ใช้อีเมล @kku.ac.th เท่านั้น',
            'email.unique' => 'อีเมลนี้มีในระบบแล้ว',
            'role.required' => 'กรุณาเลือกสิทธิ',
        ]);
    }

    private function syncCategories(PortalUser $user, array $categoryIds): void
    {
        $user->categories()->sync($user->role === PortalUser::ROLE_EXECUTIVE ? $categoryIds : []);
    }

    private function isLastAdmin(PortalUser $user): bool
    {
        return PortalUser::query()
            ->where('role', PortalUser::ROLE_ADMIN)
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->doesntExist();
    }
}
