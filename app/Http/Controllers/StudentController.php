<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation Form Filed
        $request->validate([
            'st_name' => 'required|max:100',
            'roll' => 'required|unique:students|max:20',
            'phone' => 'required|unique:students|max:11',
            
        ]);

        // Store Data in Database
        Student::create([
            'st_name'  => $request->st_name,
            'roll'  => $request->roll,
            'depertment'  => $request->depertment,
            'address'  => $request->address,
            'phone'  => $request->phone,
        ]);

        return back();
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $studentGet = Student::where('id', $id)->first();

        return view('student.view', compact('studentGet'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::where('id', $id)->first();

        return view('student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation Form Filed
        $request->validate([
            'st_name' => 'required|max:100',
            'phone' => 'required|max:11',
        ]);

        // Update Form Data
        Student::where('id', $id)->update([
            'st_name'  => $request->st_name,
            'address'  => $request->address,
            'phone'  => $request->phone,
        ]);

        return redirect(route('student.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Student::where('id', $id)->delete();
        return back();
    }
}
