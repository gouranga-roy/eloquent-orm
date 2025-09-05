<?php

namespace App\Http\Controllers;

use App\Models\Developer;
use Illuminate\Http\Request;

class DeveloperController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devs = Developer::all();
        return view('devs.index', compact('devs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('devs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Form Validation
        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'birth_year' => 'required',
            'bangla' => 'required|integer',
            'english' => 'required|integer',
            'math' => 'required|integer',
            'science' => 'required|integer',
            'social_sce' => 'required|integer',
            'relation' => 'required|integer',
        ]);

        // Store data in Developers Table
        Developer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birth_year' => $request->birth_year,
            'bangla' => $request->bangla,
            'english' => $request->english,
            'math' => $request->math,
            'science' => $request->science,
            'social_sce' => $request->social_sce,
            'relation' => $request->relation,
        ]);

   
        
        return back()->with('success', 'Developer created successful');
    }

    /**
     * Display the specified resource.
     */
    public function show(Developer $developer)
    {
        return view('devs.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Developer $developer)
    {
        return view('devs.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Developer $developer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Developer $developer)
    {
        //
    }
}
