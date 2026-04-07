<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Http\Requests\StoreAlumniRequest;
use App\Http\Requests\UpdateAlumniRequest;

class AlumniController extends Controller
{
    public function index()
    {
        return view('alumni.index', [
            'alumni' => Alumni::orderBy('id', 'desc')->get(),
        ]);
    }

    public function create()
    {
        return view('alumni.create');
    }

    public function store(StoreAlumniRequest $request)
    {
        Alumni::create($request->validated());

        return redirect()->route('alumni.index')->with('success', 'Alumni created successfully.');
    }

    public function show(Alumni $alumni)
    {
        return view('alumni.show', compact('alumni'));
    }

    public function edit(Alumni $alumni)
    {
        return view('alumni.edit', compact('alumni'));
    }

    public function update(UpdateAlumniRequest $request, Alumni $alumni)
    {
        $alumni->update($request->validated());

        return redirect()->route('alumni.index')->with('success', 'Alumni updated successfully.');
    }

    public function destroy(Alumni $alumni)
    {
        $alumni->delete();

        return redirect()->route('alumni.index')->with('success', 'Alumni deleted successfully.');
    }
}

