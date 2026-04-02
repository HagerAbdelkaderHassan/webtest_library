<?php

namespace App\Http\Controllers;

use App\Models\User;

class RoleController extends Controller
{
    public function index()
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied. Admin only.');
        }

        // تعريف الأدوار والصلاحيات
        $roles = [
            'admin' => [
                'manage-books',
                'view-members', 
                'create-librarian',
                'borrow-books',
                'view-books'
            ],
            'librarian' => [
                'manage-books',
                'view-members',
                'view-books'
            ],
            'member' => [
                'borrow-books',
                'view-books'
            ]
        ];

        return view('roles.index', compact('roles'));
    }
}