@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-4 pt-4">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2>Create Student</h2>
                    <a href="{{ route('student.index') }}" class="btn btn-primary">Home</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.store') }}" method="POST">
                        @csrf
                        @method('post')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" name="st_name" id="name">
                            @error('st_name')
                                <p>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="roll" class="form-label">Roll</label>
                            <input type="text" class="form-control" name="roll" id="roll">
                             @error('roll')
                                <p>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="depertment" class="form-label">Depertment</label>
                            <input type="text" class="form-control" name="depertment" id="depertment">
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" id="address">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" id="phone">
                             @error('phone')
                                <p>{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection