<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SuperadminController extends Controller
{
    public function index()
    {
        // View all admins
        $admins = User::where('role', 'admin')->get();
        return view('superadmin.dashboard', compact('admins'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'role' => 'required|in:admin,client', // Can change back to client
        ]);

        $user->update($request->only('username', 'phone_number', 'address', 'role'));
        
        return back()->with('success', 'Admin updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $user->delete();
        return back()->with('success', 'Admin deleted successfully!');
    }
}
