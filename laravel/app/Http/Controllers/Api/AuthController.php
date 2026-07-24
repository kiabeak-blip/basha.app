<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'pin_code' => ['required', 'string'],
        ]);

        $user = User::where('branch_id', $data['branch_id'])
            ->where('pin_code', $data['pin_code'])
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'pin_code' => 'Invalid PIN for this branch.',
            ]);
        }

        return response()->json([
            'token' => $user->createToken($user->role.'-device')->plainTextToken,
            'user' => $user->load('branch'),
        ]);
    }
}
