<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', ['branches' => Branch::orderBy('name')->get()]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'pin_code' => ['required', 'string'],
        ]);

        $user = User::where('branch_id', $data['branch_id'])
            ->where('pin_code', $data['pin_code'])
            ->where('role', 'admin')
            ->first();

        if (! $user) {
            return back()->withErrors(['pin_code' => 'Invalid PIN, or that PIN is not an admin.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
