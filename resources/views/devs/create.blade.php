@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-4 pt-4">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2>Create Developer</h2>
                    <a href="{{ route('devs.index') }}" class="btn btn-primary">Home</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('devs.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" id="first_name" value="{{old('first_name')}}">
                            @error('first_name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" id="last_name" value="{{old('last_name')}}">
                             @error('last_name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="birth-year" class="form-label">Birth Year</label>
                            <input type="text" class="form-control" name="birth_year" id="birth-year" value="{{old('birth_year')}}">
                            @error('birth_year')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bangla" class="form-label">Bangla</label>
                            <input type="number" class="form-control" name="bangla" id="bangla" value="{{old('bangla')}}">
                            @error('bangla')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="english" class="form-label">English</label>
                            <input type="number" class="form-control" name="english" id="english" value="{{old('english')}}">
                            @error('english')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="math" class="form-label">Math</label>
                            <input type="number" class="form-control" name="math" id="math" value="{{old('math')}}">
                            @error('math')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="science" class="form-label">Math</label>
                            <input type="number" class="form-control" name="science" id="science" value="{{old('science')}}">
                            @error('science')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="social_sce" class="form-label">Math</label>
                            <input type="number" class="form-control" name="social_sce" id="social_sce" value="{{old('social_sce')}}">
                            @error('social_sce')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="relation" class="form-label">Religion</label>
                            <input type="number" class="form-control" name="relation" id="relation" value="{{old('relation')}}">
                            @error('relation')
                                <p class="text-danger">{{ $message }}</p>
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