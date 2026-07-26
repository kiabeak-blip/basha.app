<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        return DiningTable::where('branch_id', $data['branch_id'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
