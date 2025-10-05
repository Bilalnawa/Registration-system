<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $list = Student::all();
        return view('student.index', compact('list'));
    }

    public function studentForm()
    {
        return view('student.form');
    }

    public function savestudentdata(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|regex:/^[A-Za-z\s]+$/',
            'roll_no' => 'required|string|max:50|unique:students,roll_no',
            'class' => 'required|string|max:100',
            'fee' => 'required|numeric|between:500,50000',
        ]);

        Student::create($validated);

        return redirect()->back()->with('success', 'Student saved successfully!');
    }

    public function UpdateRecordForm($id)
    {
        $student = Student::findOrFail($id);
        return view('student.form-update', compact('student'));
    }

    public function UpdateRecordSave(Request $request)
    {
        $id = $request->input('id');
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|regex:/^[A-Za-z\s]+$/',
            'roll_no' => 'required|string|max:50|unique:students,roll_no,' . $id,
            'class' => 'required|string|max:100',
            'fee' => 'required|numeric|between:500,50000',
        ]);

        $student->update($validated);

        return redirect()->route('student.index')->with('success', 'Student updated successfully!');
    }

    public function delete($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('student.index')->with('success', 'Student deleted successfully!');
    }
}
