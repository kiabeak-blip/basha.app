<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QualityGrade;
use Illuminate\Http\Request;

class QualityGradeController extends Controller
{
    public function index()
    {
        return view('admin.grades.index', ['grades' => QualityGrade::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.grades.create');
    }

    public function store(Request $request)
    {
        QualityGrade::create($this->validateGrade($request));

        return redirect()->route('admin.grades.index')->with('status', 'Grade added.');
    }

    public function edit(QualityGrade $grade)
    {
        return view('admin.grades.edit', ['grade' => $grade]);
    }

    public function update(Request $request, QualityGrade $grade)
    {
        $grade->update($this->validateGrade($request));

        return redirect()->route('admin.grades.index')->with('status', 'Grade updated.');
    }

    public function destroy(QualityGrade $grade)
    {
        if ($grade->productPrices()->exists()) {
            return back()->withErrors(['grade' => 'Remove its product prices first.']);
        }

        $grade->delete();

        return redirect()->route('admin.grades.index')->with('status', 'Grade removed.');
    }

    private function validateGrade(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
        ]);
    }
}
