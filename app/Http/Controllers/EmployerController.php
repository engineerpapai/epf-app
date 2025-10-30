<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    public function index()
    {
        $employers = Employer::all();

        return view('employers.index', compact('employers'));
    }

    public function create()
    {
        return view('employers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);
        Employer::create($request->only('title'));

        return redirect()->route('employers.index')->with('success', 'Employer created successfully.');
    }

    public function edit(Employer $Employer)
    {
        return view('employers.edit', compact('Employer'));
    }

    public function update(Request $request, Employer $Employer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);
        $Employer->update($request->only('title'));

        return redirect()->route('employers.index')->with('success', 'Employer updated successfully.');
    }

    public function destroy(Employer $Employer)
    {
        $Employer->delete();

        return redirect()->route('employers.index')->with('success', 'Employer deleted successfully.');
    }
}
