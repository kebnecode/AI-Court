<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('court')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $courts = Court::where('is_active', true)->get();
        return view('admin.users.create', compact('courts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,judge,lawyer,clerk,litigant',
            'subscription_tier' => 'required|in:free,basic,pro,enterprise',
            'court_id' => 'nullable|exists:courts,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'bar_number' => 'nullable|string|max:50',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $courts = Court::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'courts'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,judge,lawyer,clerk,litigant',
            'subscription_tier' => 'required|in:free,basic,pro,enterprise',
            'court_id' => 'nullable|exists:courts,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'bar_number' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }
}
