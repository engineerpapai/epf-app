@extends('layouts.app')


@section('content')
    <div class="card shadow rounded-4 border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle rounded-3 overflow-hidden">
                    <thead class="table-light">
                        <tr>
                <div class="card shadow rounded-4 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0">Employees for <span class="text-primary fw-bold">{{ $employer->title }}</span></h2>
                            <div class="d-flex gap-2">
                                <a href="{{ route('employees.create', $employer->id) }}" class="btn btn-primary px-4 py-2 fw-bold" style="background: linear-gradient(90deg,#3b82f6 0%,#6366f1 100%); border:none;">+ Add Employee</a>
                                <a href="{{ route('employees.export', $employer->id) }}" class="btn btn-success px-4 py-2 fw-bold" style="background: linear-gradient(90deg,#22c55e 0%,#16a34a 100%); border:none;">Export EPF Text</a>
                            </div>
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle rounded-3 overflow-hidden">
                                <thead style="background: linear-gradient(90deg,#e0e7ff 0%,#f1f5f9 100%);">
                                    <tr>
                                        <th class="fw-bold">ID</th>
                                        <th class="fw-bold">UAN</th>
                                        <th class="fw-bold">First Name</th>
                                        <th class="fw-bold">Last Name</th>
                                        <th class="fw-bold">Gross Salary</th>
                                        <th class="fw-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employees as $employee)
                                        <tr>
                                            <td class="fw-semibold">{{ $employee->id }}</td>
                                            <td class="fw-semibold">{{ $employee->uan }}</td>
                                            <td>{{ $employee->first_name }}</td>
                                            <td>{{ $employee->last_name }}</td>
                                            <td>{{ number_format($employee->gross_salary, 2) }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('employees.edit', [$employer->id, $employee->id]) }}" class="btn btn-warning btn-sm px-3 fw-bold text-white" style="background: linear-gradient(90deg,#f59e42 0%,#fbbf24 100%); border:none;">Edit</a>
                                                    <form action="{{ route('employees.destroy', [$employer->id, $employee->id]) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm px-3 fw-bold" style="background: linear-gradient(90deg,#ef4444 0%,#f87171 100%); border:none;" onclick="return confirm('Are you sure?')">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
