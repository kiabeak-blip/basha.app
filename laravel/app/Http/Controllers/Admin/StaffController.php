<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        return view('admin.staff.index', [
            'staff' => User::with('branch')->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.staff.create', ['branches' => Branch::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateStaff($request);

        User::create([
            ...$data,
            // Staff authenticate with a branch + PIN, not a password — the
            // column is required by the base users table, so fill it with
            // something unusable rather than leaving it guessable.
            'password' => Hash::make(Str::random(40)),
        ]);

        return redirect()->route('admin.staff.index')->with('status', 'Staff member added.');
    }

    public function edit(User $staff)
    {
        return view('admin.staff.edit', ['staffMember' => $staff, 'branches' => Branch::orderBy('name')->get()]);
    }

    public function update(Request $request, User $staff)
    {
        $data = $this->validateStaff($request, $staff);

        $staff->update($data);

        return redirect()->route('admin.staff.index')->with('status', 'Staff member updated.');
    }

    public function destroy(User $staff)
    {
        if ($staff->id === Auth::id()) {
            return back()->withErrors(['staff' => "You can't delete your own account while logged in."]);
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')->with('status', 'Staff member removed.');
    }

    private function validateStaff(Request $request, ?User $staff = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff)],
            'role' => ['required', 'in:admin,server,kitchen,cashier'],
            'branch_id' => ['required', 'exists:branches,id'],
            'pin_code' => [
                'required', 'string', 'max:6',
                Rule::unique('users', 'pin_code')->where('branch_id', $request->input('branch_id'))->ignore($staff),
            ],
        ]);
    }
}
