<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Employer;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index($employer_id)
    {
        $employer = Employer::findOrFail($employer_id);
        $employees = Employee::where('employer_id', $employer_id)->get();

        return view('employees.index', compact('employer', 'employees'));
    }

    public function create($employer_id)
    {
        $employer = Employer::findOrFail($employer_id);

        return view('employees.create', compact('employer'));
    }

    public function store(Request $request, $employer_id)
    {
        try {
            $request->validate([
                'uan' => 'required',
                'first_name' => 'required',
                'last_name' => 'required',
                'gross_salary' => 'required|numeric',
                'epf_amt' => 'required|numeric',
                'eps_amt' => 'required|numeric',
                'edli_amt' => 'required|numeric',
                'ee_amt' => 'required|numeric',
                'er_amt' => 'required|numeric',
                'ncr_days' => 'required|integer',
                'refunds' => 'nullable|numeric',
                'calculate_eps_amt' => 'required|numeric',
            ]);

            Employee::create(array_merge($request->all(), ['employer_id' => $employer_id]));

            return redirect()->route('employers.employe', $employer_id)->with('success', 'Employee created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit($employer_id, $id)
    {
        $employer = Employer::findOrFail($employer_id);
        $employee = Employee::findOrFail($id);

        return view('employees.edit', compact('employer', 'employee'));
    }

    public function update(Request $request, $employer_id, $id)
    {
        $request->validate([
            'uan' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'gross_salary' => 'required|numeric',
            'epf_amt' => 'required|numeric',
            'eps_amt' => 'required|numeric',
            'edli_amt' => 'required|numeric',
            'ee_amt' => 'required|numeric',
            'er_amt' => 'required|numeric',
            'ncr_days' => 'required|integer',
            'refunds' => 'nullable|numeric',
        ]);
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employers.employe', $employer_id)->with('success', 'Employee updated successfully.');
    }

    public function destroy($employer_id, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employers.employe', $employer_id)->with('success', 'Employee deleted successfully.');
    }

    public function export($employer_id)
    {
        $employees = Employee::where('employer_id', $employer_id)->get();
        $delimiter = '#~#';
        $lines = [];
        foreach ($employees as $employee) {
            $lines[] = implode($delimiter, [
                $employee->uan,
                $employee->first_name.' '.$employee->last_name,
                $employee->gross_salary,
                $employee->epf_amt,
                $employee->eps_amt,
                $employee->edli_amt,
                $employee->ee_amt,
                $employee->calculate_eps_amt,
                $employee->er_amt,
                $employee->ncr_days,
                $employee->refunds,
            ]);
        }
        $content = implode("\r\n", $lines);
        $filename = 'employees_'.$employer_id.'_'.date('Ymd_His').'.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
