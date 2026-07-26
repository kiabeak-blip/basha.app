<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\DiningTable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TableController extends Controller
{
    public function index()
    {
        return view('admin.tables.index', [
            'tables' => DiningTable::with('branch')->orderBy('branch_id')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.tables.create', ['branches' => Branch::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateTable($request);

        DiningTable::create([...$data, 'is_active' => $request->boolean('is_active', true)]);

        return redirect()->route('admin.tables.index')->with('status', 'Table added.');
    }

    public function edit(DiningTable $table)
    {
        return view('admin.tables.edit', ['diningTable' => $table, 'branches' => Branch::orderBy('name')->get()]);
    }

    public function update(Request $request, DiningTable $table)
    {
        $data = $this->validateTable($request, $table);

        $table->update([...$data, 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.tables.index')->with('status', 'Table updated.');
    }

    public function destroy(DiningTable $table)
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('status', 'Table removed.');
    }

    private function validateTable(Request $request, ?DiningTable $table = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('dining_tables', 'name')->where('branch_id', $request->input('branch_id'))->ignore($table),
            ],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);
    }
}
