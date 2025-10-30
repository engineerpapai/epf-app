@extends('layouts.app')

@section('sidebar')
    @include('components.sidebar')
@endsection

@section('content')
    <div class="card shadow rounded-4 border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Employeers</h2>
                <a href="{{ route('employers.create') }}" class="btn btn-primary px-4 py-2">+ Add Employeer</a>
            </div>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle rounded-3 overflow-hidden">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Title</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employers as $employer)
                            <tr>
                                <td class="fw-semibold">{{ $employer->id }}</td>
                                <td class="fw-semibold">{{ $employer->title }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('employers.edit', $employer) }}" class="btn btn-warning btn-sm px-3 fw-bold text-white" style="background: linear-gradient(90deg,#f59e42 0%,#fbbf24 100%); border:none;">Edit</a>
                                        <a href="{{ route('employers.employe', $employer->id) }}" class="btn btn-info btn-sm px-3 fw-bold text-white" style="background: linear-gradient(90deg,#0ea5e9 0%,#2563eb 100%); border:none;">Employee List</a>
                                        <form action="{{ route('employers.destroy', $employer) }}" method="POST" style="display:inline-block;">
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
@endsection
