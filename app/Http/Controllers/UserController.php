<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->orderBy('name');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        $data = [
            'users' => $users,
            'roles' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_USER => 'User',
            ],
        ];

        if ($request->ajax()) {
            return view('admin.users.partial', $data)->render();
        }

        return view('admin.users.index', $data);
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:' . implode(',', [User::ROLE_ADMIN, User::ROLE_USER]),
        ]);

        // Ngăn admin tự hạ quyền cuối cùng của hệ thống (tối thiểu 1 admin)
        if ($user->isAdmin() && $request->role !== User::ROLE_ADMIN) {
            $adminCount = User::where('role', User::ROLE_ADMIN)->count();
            if ($adminCount <= 1) {
                return back()->withErrors([
                    'role' => 'Cần ít nhất 1 quản trị viên trong hệ thống.',
                ]);
            }
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "Cập nhật vai trò cho {$user->name} thành công.");
    }
}

