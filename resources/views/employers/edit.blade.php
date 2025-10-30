@extends('layouts.app')

@section('sidebar')
    @include('components.sidebar')
@endsection

@section('content')
    <div class="container mt-4">
        <h2>Edit Employeer</h2>
        <form action="{{ route('employers.update', $employeer) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $employeer->title) }}" required>
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('employers.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
