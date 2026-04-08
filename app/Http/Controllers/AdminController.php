<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'client')->get();
        return view('admin.dashboard', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        User::create([
            'username' => $request->username,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'role' => 'client',
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Client created successfully!');
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'client') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $user->update($request->only('username', 'phone_number', 'address'));
        return back()->with('success', 'Client updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'client') {
            abort(403, 'Unauthorized action.');
        }
        $user->delete();
        return back()->with('success', 'Client deleted successfully!');
    }
}
