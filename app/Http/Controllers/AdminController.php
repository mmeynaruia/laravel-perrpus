<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with users and petugas tables.
     */
    public function index()
    {
        // Don't fetch the currently logged in admin so they don't delete themselves
        $users = User::where('id', '!=', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->groupBy('role');
                    
        return view('dashboard.admin', compact('users'));
    }

    /**
     * Delete a specific user from the database.
     */
    public function destroyUser(User $user)
    {
        // Prevent deleting yourself or other admins as a basic safeguard
        if ($user->role === 'admin') {
            return redirect()->back()->withErrors(['error' => 'You cannot delete another Administrator from here.']);
        }

        $user->delete();

        return redirect()->back()->with('success', "Account for {$user->name} has been deleted.");
    }

    /**
     * Update a user's role (Promote to Petugas or Demote to User).
     */
    public function updateRole(Request $request, User $user)
    {
        // Protect admins from being modified
        if ($user->role === 'admin') {
            return redirect()->back()->withErrors(['error' => 'You cannot modify the role of an Administrator.']);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:user,petugas'],
        ]);

        $user->update(['role' => $validated['role']]);

        $action = $validated['role'] === 'petugas' ? 'promoted to Librarian' : 'demoted to Member';
        
        return redirect()->back()->with('success', "{$user->name} has been {$action}.");
    }
}
