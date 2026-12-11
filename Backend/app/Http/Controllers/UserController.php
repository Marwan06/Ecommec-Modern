<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::query()->latest()->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['nullable', 'in:owner,admin,editor'],
            'img' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $imgName = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $ext = $file->getClientOriginalExtension();
            $imgName = 'user_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $file->move(public_path('uploads/users'), $imgName);
        }

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = bcrypt($validated['password']);
        $user->role = $validated['role'] ?? 'editor';
        $user->img = $imgName;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User saved successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['nullable', 'in:owner,admin,editor'],
            'img' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->role = $validated['role'] ?? $user->role ?? 'editor';

        if ($request->hasFile('img')) {
            // optionally delete previous image
            if ($user->img && file_exists(public_path('uploads/users/' . $user->img))) {
                @unlink(public_path('uploads/users/' . $user->img));
            }

            $file = $request->file('img');
            $ext = $file->getClientOriginalExtension();
            $imgName = 'user_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $file->move(public_path('uploads/users'), $imgName);
            $user->img = $imgName;
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->img && file_exists(public_path('uploads/users/' . $user->img))) {
            @unlink(public_path('uploads/users/' . $user->img));
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}


