<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class MarksheetController extends Controller
{
    public function create()
    {
        return view('marksheet.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'roll_no' => 'required|unique:students,roll_no',
            'class' => 'required',
            'gujarati' => 'required|integer|min:0|max:100',
            'english' => 'required|integer|min:0|max:100',
            'maths' => 'required|integer|min:0|max:100',
            'science' => 'required|integer|min:0|max:100',
            'computer' => 'required|integer|min:0|max:100',
        ]);

        $student = Student::create($request->all());

        return redirect()->route('marksheet.show', $student->id);
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);

        $total = $student->gujarati +
                 $student->english +
                 $student->maths +
                 $student->science +
                 $student->computer;

        $percentage = $total / 5;

        $result = (
            $student->gujarati >= 33 &&
            $student->english >= 33 &&
            $student->maths >= 33 &&
            $student->science >= 33 &&
            $student->computer >= 33
        ) ? 'PASS' : 'FAIL';

        return view('marksheet.show', compact(
            'student',
            'total',
            'percentage',
            'result'
        ));
    }
}