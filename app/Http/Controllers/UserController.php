<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::latest()->paginate(12);
        $roles = $this->assignableRoles($request);

        return view('settings.users', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in($this->assignableRoles($request))],
            'phone' => 'nullable|string|max:30',
            'is_active' => 'sometimes|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);

        return back()->with('success', __('User account created successfully.'));
    }

    public function update(Request $request, User $user)
    {
        abort_if(
            $user->role === 'super_admin' && $request->user()->role !== 'super_admin',
            403,
            __('Only a super administrator can modify a super administrator account.')
        );

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role' => ['required', Rule::in($this->assignableRoles($request))],
            'phone' => 'nullable|string|max:30',
            'is_active' => 'sometimes|boolean',
        ]);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        return back()->with('success', __('User account updated successfully.'));
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, __('You cannot delete your own account.'));
        abort_if(
            $user->role === 'super_admin' && $request->user()->role !== 'super_admin',
            403,
            __('Only a super administrator can delete a super administrator account.')
        );

        $user->delete();

        return back()->with('success', __('User account deleted successfully.'));
    }

    private function assignableRoles(Request $request): array
    {
        $roles = ['school_admin', 'teacher', 'accountant', 'staff'];

        if ($request->user()->role === 'super_admin') {
            array_unshift($roles, 'super_admin');
        }

        return $roles;
    }
}
