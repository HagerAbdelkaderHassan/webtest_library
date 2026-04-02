<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of all members (role = member)
     */
    public function index()
    {
        // منع غير الـ Admin و Librarian
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        
        // جيب بس اللي role = member
        $users = User::where('role', 'member')->get();
        return view('users.index', compact('users'));
    }
    
    /**
     * Show form to create a new Librarian (Admin only)
     */
    public function createLibrarian()
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied. Admin only.');
        }
        
        return view('users.create-librarian');
    }
    
    /**
     * Store a newly created Librarian in database (Admin only)
     */
    public function storeLibrarian(Request $request)
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied. Admin only.');
        }
        
        // التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);
        
        // إنشاء حساب Librarian جديد
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'librarian',
            'borrow_limit' => 0,
            'borrowed_count' => 0,
        ]);
        
        // التوجيه لصفحة الأعضاء مع رسالة نجاح
        return redirect()->route('members.index')->with('success', 'Librarian created successfully!');
    }
    
    /**
     * Show user profile page
     */
    public function profile()
    {
        $user = auth()->user();
        return view('users.profile', compact('user'));
    }
    
    /**
     * Show edit user form (optional - for extra credit)
     */
    public function edit(User $user)
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        
        return view('users.edit', compact('user'));
    }
    
    /**
     * Update user information (optional - for extra credit)
     */
    public function update(Request $request, User $user)
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->update($request->only('name', 'email'));
        
        return redirect()->route('members.index')->with('success', 'User updated successfully!');
    }
    
    /**
     * Delete user (optional - for extra credit)
     */
    public function destroy(User $user)
    {
        // منع غير الـ Admin
        if (!auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        
        // منع حذف الـ Admin نفسه
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return redirect()->route('members.index')->with('success', 'User deleted successfully!');
    }
}