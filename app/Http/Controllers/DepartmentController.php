<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();

        return view('index', compact('departments'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Department::create([
            'name' => $request->name
        ]);

        return redirect()->route('departments.index');
    }

    public function show($id)
    {
        $department = Department::findOrFail($id);
        return view('show', compact('department'));
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'name' => $request->name,
        ]);

        return redirect()->route('departments.index');
    }

    public function destroy($id)
    {
        $departments = Department::findOrFail($id);
        $departments->delete();
    }
}
