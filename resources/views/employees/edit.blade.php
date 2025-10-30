@extends('layouts.app')

@section('sidebar')
    @include('components.sidebar')
@endsection

@section('content')
    <div class="container mt-4">
        <h2>Edit Employee for {{ $employer->title }}</h2>
        <form action="{{ route('employees.update', [$employer->id, $employee->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="uan" class="form-label">UAN</label>
                    <input type="text" name="uan" id="uan" class="form-control" value="{{ old('uan', $employee->uan) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="gross_salary" class="form-label">Gross Salary</label>
                    <input type="text" name="gross_salary" id="gross_salary" class="form-control numeric" value="{{ old('gross_salary', $employee->gross_salary) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="epf_amt" class="form-label">EPF Amt</label>
                    <input type="text" step="0.01" name="epf_amt" id="epf_amt" class="form-control numeric" data-linked="pair-epf-eps" value="{{ old('epf_amt', $employee->epf_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="eps_amt" class="form-label">EPS Amt</label>
                    <input type="text" step="0.01" name="eps_amt" id="eps_amt" class="form-control numeric" data-linked="pair-epf-eps" value="{{ old('eps_amt', $employee->eps_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="edli_amt" class="form-label">EDLI Amt</label>
                    <input type="text" step="0.01" name="edli_amt" id="edli_amt" class="form-control numeric" value="{{ old('edli_amt', $employee->edli_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="ee_amt" class="form-label">EE Amt</label>
                    <input type="text" step="0.01" name="ee_amt" id="ee_amt" class="form-control numeric" value="{{ old('ee_amt', $employee->ee_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="calculate_eps_amt" class="form-label">Calculated EPS Amt</label>
                    <input type="text" step="0.01" name="calculate_eps_amt" id="calculate_eps_amt" class="form-control numeric" value="{{ old('calculate_eps_amt', $employee->calculate_eps_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="er_amt" class="form-label">ER Amt</label>
                    <input type="text" step="0.01" name="er_amt" id="er_amt" class="form-control numeric" value="{{ old('er_amt', $employee->er_amt) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="ncr_days" class="form-label">NCR Days</label>
                    <input type="text" name="ncr_days" id="ncr_days" class="form-control numeric" value="{{ old('ncr_days', $employee->ncr_days) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="refunds" class="form-label">Refunds</label>
                    <input type="text" step="0.01" name="refunds" id="refunds" class="form-control numeric" value="{{ old('refunds', $employee->refunds) }}">
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('employers.employe', $employer->id) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/form-control.js') }}"></script>
@endsection
